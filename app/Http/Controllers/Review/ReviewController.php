<?php

namespace App\Http\Controllers\Review;

use App\Enums\ReviewRating;
use App\Http\Controllers\Controller;
use App\Models\Word;
use App\Services\Gamification\AchievementUnlocker;
use App\Services\Gamification\StreakService;
use App\Services\Gamification\XpCalculator;
use App\Services\Srs\DueWordsQuery;
use App\Services\Srs\ReviewScheduler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ReviewController extends Controller
{
    public function __construct(
        private DueWordsQuery $dueWordsQuery,
        private ReviewScheduler $reviewScheduler,
        private XpCalculator $xpCalculator,
        private StreakService $streakService,
        private AchievementUnlocker $achievementUnlocker,
    ) {}

    public function index(Request $request): Response
    {
        $user = $request->user();
        $profile = $user->learningProfile ?? $user->learningProfile()->create();

        return Inertia::render('review/index', [
            'dueCount' => $this->dueWordsQuery->count($user),
            'dailyReviewGoal' => $profile->daily_review_goal,
            'reviewDirection' => $profile->review_direction,
        ]);
    }

    public function session(Request $request): Response
    {
        $user = $request->user();
        $profile = $user->learningProfile ?? $user->learningProfile()->create();

        $limit = min(
            max((int) $request->integer('limit', $profile->daily_review_goal), 1),
            100,
        );

        $words = $this->dueWordsQuery
            ->get($user, $limit)
            ->map(function (Word $word) use ($profile): array {
                return match ($profile->review_direction) {
                    'meaning_to_word' => [
                        'id' => $word->id,
                        'prompt' => $word->meaning,
                        'answer_hint' => $word->part_of_speech,
                        'direction' => 'meaning_to_word',
                        'meta' => [
                            'srs_stage' => $word->srs_stage,
                            'is_leech' => $word->is_leech,
                        ],
                    ],
                    default => [
                        'id' => $word->id,
                        'prompt' => $word->word,
                        'answer_hint' => $word->part_of_speech,
                        'direction' => 'word_to_meaning',
                        'meta' => [
                            'srs_stage' => $word->srs_stage,
                            'is_leech' => $word->is_leech,
                            'examples' => $word->examples,
                        ],
                    ],
                };
            });

        return Inertia::render('review/session', [
            'queue' => $words,
            'dueRemaining' => $this->dueWordsQuery->count($user),
        ]);
    }

    public function rate(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'word_id' => [
                'required',
                'integer',
                Rule::exists('words', 'id')->where(fn ($query) => $query->where('user_id', $user->id)),
            ],
            'rating' => ['required', Rule::enum(ReviewRating::class)],
            'was_correct' => ['required', 'boolean'],
            'confidence' => ['nullable', 'integer', 'min:1', 'max:5'],
        ]);

        $word = Word::query()
            ->where('user_id', $user->id)
            ->whereKey($validated['word_id'])
            ->firstOrFail();

        $rating = $validated['rating'];
        $wasCorrect = (bool) $validated['was_correct'];

        $this->reviewScheduler->applyReview(
            $word,
            $user,
            $rating,
            $wasCorrect,
            $validated['confidence'] ?? null,
        );

        $profile = $user->learningProfile ?? $user->learningProfile()->create();
        $reviewXp = $this->xpCalculator->forReview($rating, $wasCorrect);
        $this->xpCalculator->apply($profile, $reviewXp);

        $activity = $this->streakService->getOrCreateTodayActivity($user);
        $activity->reviews_completed++;
        $activity->xp_earned += $reviewXp;
        $activity->save();

        $this->streakService->recordActivity($user);
        $this->streakService->syncGoalMet($user, $activity, $profile);
        $unlocked = $this->achievementUnlocker->evaluate($user);

        if ($request->expectsJson()) {
            return back();
        }

        if ($unlocked->isNotEmpty()) {
            Inertia::flash('toast', [
                'type' => 'success',
                'message' => __('Achievement unlocked: :name', [
                    'name' => $unlocked->first()->achievementDefinition->name ?? __('Achievement'),
                ]),
            ]);
        }

        return back();
    }
}
