<?php

namespace App\Services\Srs;

use App\Enums\LearningStatus;
use App\Enums\ReviewRating;
use App\Models\User;
use App\Models\UserLearningProfile;
use App\Models\Word;
use App\Models\WordReview;
use Illuminate\Support\Carbon;

class ReviewScheduler
{
    /** @var list<int> */
    public const DEFAULT_INTERVALS = [0, 1, 3, 7, 14, 30];

    private const MAX_STAGE = 5;

    public function __construct(
        private LeechDetector $leechDetector,
    ) {}

    public function applyReview(
        Word $word,
        User $user,
        ReviewRating $rating,
        bool $wasCorrect = true,
        ?int $confidence = null,
    ): WordReview {
        $stageBefore = $word->srs_stage;
        $intervals = $this->resolveIntervals($user);

        if ($wasCorrect) {
            $word->correct_streak++;
            $word->srs_stage = $this->stageAfterCorrectAnswer($word->srs_stage, $rating);
            $word->ease_bucket = $rating->value;
        } else {
            $word->correct_streak = 0;
            $word->lapse_count++;
            $word->srs_stage = 0;
            $word->ease_bucket = ReviewRating::Hard->value;
        }

        $this->leechDetector->syncLeechStatus($word);

        $word->learning_status = $this->resolveLearningStatus($word->srs_stage);
        $word->next_review_at = $this->calculateNextReviewAt($word->srs_stage, $intervals);

        $word->save();

        return WordReview::query()->create([
            'user_id' => $user->id,
            'word_id' => $word->id,
            'rating' => $rating->value,
            'stage_before' => $stageBefore,
            'stage_after' => $word->srs_stage,
            'confidence' => $confidence,
            'was_correct' => $wasCorrect,
            'reviewed_at' => Carbon::now(),
        ]);
    }

    /**
     * @param  list<int>  $intervals
     */
    public function calculateNextReviewAt(int $stage, array $intervals): Carbon
    {
        $days = $intervals[min($stage, count($intervals) - 1)] ?? 0;

        return Carbon::now()->addDays($days);
    }

    /**
     * @return list<int>
     */
    public function resolveIntervals(User $user): array
    {
        /** @var UserLearningProfile|null $profile */
        $profile = $user->learningProfile;

        if ($profile?->srs_intervals !== null && $profile->srs_intervals !== []) {
            return array_values($profile->srs_intervals);
        }

        return self::DEFAULT_INTERVALS;
    }

    private function stageAfterCorrectAnswer(int $currentStage, ReviewRating $rating): int
    {
        return match ($rating) {
            ReviewRating::Easy => min(self::MAX_STAGE, $currentStage + 2),
            ReviewRating::Medium => min(self::MAX_STAGE, $currentStage + 1),
            ReviewRating::Hard => min(self::MAX_STAGE, $currentStage),
        };
    }

    private function resolveLearningStatus(int $stage): LearningStatus
    {
        if ($stage >= self::MAX_STAGE) {
            return LearningStatus::Mastered;
        }

        if ($stage > 0) {
            return LearningStatus::Learning;
        }

        return LearningStatus::New;
    }
}
