<?php

namespace App\Services\Gamification;

use App\Enums\ReviewRating;
use App\Models\UserLearningProfile;

class XpCalculator
{
    public function forWordAdded(): int
    {
        return 10;
    }

    public function forReview(ReviewRating $rating, bool $wasCorrect): int
    {
        if (! $wasCorrect) {
            return 2;
        }

        return match ($rating) {
            ReviewRating::Easy => 15,
            ReviewRating::Medium => 10,
            ReviewRating::Hard => 6,
        };
    }

    public function forQuizAnswer(bool $isCorrect): int
    {
        return $isCorrect ? 12 : 3;
    }

    public function forCompletedQuiz(int $correctCount, int $totalCount): int
    {
        if ($totalCount === 0) {
            return 0;
        }

        return 20 + (int) floor(($correctCount / $totalCount) * 30);
    }

    public function forSentenceJournal(): int
    {
        return 8;
    }

    public function apply(UserLearningProfile $profile, int $amount): UserLearningProfile
    {
        if ($amount <= 0) {
            return $profile;
        }

        $profile->xp += $amount;
        $profile->save();

        return $profile;
    }
}
