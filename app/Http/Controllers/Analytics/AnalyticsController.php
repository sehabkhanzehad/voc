<?php

namespace App\Http\Controllers\Analytics;

use App\Enums\LearningStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DailyActivity;
use App\Models\Word;
use App\Models\WordReview;
use App\Services\Analytics\StatsAggregator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class AnalyticsController extends Controller
{
    public function __construct(
        private StatsAggregator $statsAggregator,
    ) {}

    public function index(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('analytics/index', [
            'summary' => $this->statsAggregator->forUser($user),
            'categoryBreakdown' => Inertia::defer(fn (): array => Category::query()
                ->where('user_id', $user->id)
                ->withCount([
                    'words',
                    'words as mastered_count' => fn ($query) => $query->where('learning_status', LearningStatus::Mastered->value),
                ])
                ->orderBy('name')
                ->get()
                ->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'color' => $category->color,
                    'words_count' => $category->words_count,
                    'mastered_count' => (int) $category->mastered_count,
                ])
                ->all()),
            'reviewVolume' => Inertia::defer(fn (): array => DailyActivity::query()
                ->where('user_id', $user->id)
                ->where('activity_date', '>=', Carbon::today()->subDays(29))
                ->orderBy('activity_date')
                ->get(['activity_date', 'reviews_completed', 'words_added', 'xp_earned'])
                ->map(fn (DailyActivity $activity): array => [
                    'date' => $activity->activity_date->toDateString(),
                    'reviews_completed' => $activity->reviews_completed,
                    'words_added' => $activity->words_added,
                    'xp_earned' => $activity->xp_earned,
                ])
                ->all()),
            'learningDistribution' => Inertia::defer(fn (): array => [
                'new' => Word::query()->where('user_id', $user->id)->where('learning_status', LearningStatus::New->value)->count(),
                'learning' => Word::query()->where('user_id', $user->id)->where('learning_status', LearningStatus::Learning->value)->count(),
                'mastered' => Word::query()->where('user_id', $user->id)->where('learning_status', LearningStatus::Mastered->value)->count(),
            ]),
            'recentReviews' => Inertia::defer(fn (): array => WordReview::query()
                ->where('user_id', $user->id)
                ->with(['word:id,word,meaning'])
                ->latest('reviewed_at')
                ->limit(15)
                ->get()
                ->map(fn (WordReview $review): array => [
                    'id' => $review->id,
                    'rating' => $review->rating,
                    'was_correct' => $review->was_correct,
                    'reviewed_at' => $review->reviewed_at->toIso8601String(),
                    'word' => $review->word?->only(['id', 'word', 'meaning']),
                ])
                ->all()),
        ]);
    }
}
