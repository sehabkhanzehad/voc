<?php

namespace App\Services\Gamification;

use App\Models\AchievementDefinition;
use App\Models\DailyActivity;
use App\Models\User;
use App\Models\UserAchievement;
use App\Models\Word;
use App\Models\WordReview;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class AchievementUnlocker
{
    /**
     * @return Collection<int, UserAchievement>
     */
    public function evaluate(User $user): Collection
    {
        $definitions = AchievementDefinition::query()->orderBy('id')->get();
        $unlocked = collect();

        foreach ($definitions as $definition) {
            if ($this->hasAchievement($user, $definition)) {
                continue;
            }

            if (! $this->meetsThreshold($user, $definition)) {
                continue;
            }

            $unlocked->push(
                UserAchievement::query()->create([
                    'user_id' => $user->id,
                    'achievement_definition_id' => $definition->id,
                    'metadata' => [
                        'rule_key' => $definition->rule_key,
                        'threshold' => $definition->threshold,
                        'value' => $this->metricValue($user, $definition->rule_key),
                    ],
                    'unlocked_at' => Carbon::now(),
                ]),
            );
        }

        return $unlocked;
    }

    public function meetsThreshold(User $user, AchievementDefinition $definition): bool
    {
        return $this->metricValue($user, $definition->rule_key) >= $definition->threshold;
    }

    public function metricValue(User $user, string $ruleKey): int
    {
        return match ($ruleKey) {
            'words_added' => Word::query()->where('user_id', $user->id)->count(),
            'reviews_completed' => WordReview::query()->where('user_id', $user->id)->count(),
            'quizzes_completed' => (int) DailyActivity::query()
                ->where('user_id', $user->id)
                ->sum('quizzes_completed'),
            'streak_days' => $user->learningProfile?->streak_current ?? 0,
            'streak_best' => $user->learningProfile?->streak_best ?? 0,
            'xp_total' => $user->learningProfile?->xp ?? 0,
            'mastered_words' => Word::query()
                ->where('user_id', $user->id)
                ->where('learning_status', 'mastered')
                ->count(),
            'leeches_graduated' => Word::query()
                ->where('user_id', $user->id)
                ->where('lapse_count', 0)
                ->where('correct_streak', '>=', 3)
                ->count(),
            default => 0,
        };
    }

    private function hasAchievement(User $user, AchievementDefinition $definition): bool
    {
        return UserAchievement::query()
            ->where('user_id', $user->id)
            ->where('achievement_definition_id', $definition->id)
            ->exists();
    }
}
