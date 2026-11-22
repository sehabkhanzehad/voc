<?php

namespace App\Services\Analytics;

use App\Enums\LearningStatus;
use App\Models\DailyActivity;
use App\Models\User;
use App\Models\UserLearningProfile;
use App\Models\Word;
use App\Services\Srs\DueWordsQuery;
use Illuminate\Support\Carbon;

class StatsAggregator
{
    public function __construct(
        private DueWordsQuery $dueWordsQuery,
    ) {}

    /**
     * @return array<string, int|bool|list<array{date: string, reviews_completed: int, xp_earned: int}>>
     */
    public function forUser(User $user): array
    {
        $profile = $user->learningProfile ?? UserLearningProfile::query()->firstOrCreate(
            ['user_id' => $user->id],
        );

        $today = Carbon::today();

        $wordsQuery = Word::query()->where('user_id', $user->id);

        $todayActivity = DailyActivity::query()
            ->where('user_id', $user->id)
            ->whereDate('activity_date', $today)
            ->first();

        $recentActivity = DailyActivity::query()
            ->where('user_id', $user->id)
            ->where('activity_date', '>=', $today->copy()->subDays(6))
            ->orderBy('activity_date')
            ->get(['activity_date', 'reviews_completed', 'xp_earned'])
            ->map(fn (DailyActivity $activity): array => [
                'date' => $activity->activity_date->toDateString(),
                'reviews_completed' => $activity->reviews_completed,
                'xp_earned' => $activity->xp_earned,
            ])
            ->all();

        return [
            'total_words' => (int) $wordsQuery->clone()->count(),
            'new_words' => (int) $wordsQuery->clone()->where('learning_status', LearningStatus::New->value)->count(),
            'learning_words' => (int) $wordsQuery->clone()->where('learning_status', LearningStatus::Learning->value)->count(),
            'mastered_words' => (int) $wordsQuery->clone()->where('learning_status', LearningStatus::Mastered->value)->count(),
            'due_reviews' => $this->dueWordsQuery->count($user),
            'leeches' => (int) $wordsQuery->clone()->where('is_leech', true)->count(),
            'favorites' => (int) $wordsQuery->clone()->where('is_favorite', true)->count(),
            'xp' => $profile->xp,
            'streak_current' => $profile->streak_current,
            'streak_best' => $profile->streak_best,
            'daily_word_goal' => $profile->daily_word_goal,
            'daily_review_goal' => $profile->daily_review_goal,
            'reviews_today' => $todayActivity?->reviews_completed ?? 0,
            'words_added_today' => $todayActivity?->words_added ?? 0,
            'quizzes_today' => $todayActivity?->quizzes_completed ?? 0,
            'xp_today' => $todayActivity?->xp_earned ?? 0,
            'goal_met_today' => $todayActivity?->goal_met ?? false,
            'recent_activity' => $recentActivity,
        ];
    }
}
