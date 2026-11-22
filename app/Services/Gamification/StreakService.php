<?php

namespace App\Services\Gamification;

use App\Models\DailyActivity;
use App\Models\User;
use App\Models\UserLearningProfile;
use Illuminate\Support\Carbon;

class StreakService
{
    public function recordActivity(User $user): UserLearningProfile
    {
        $profile = $user->learningProfile ?? UserLearningProfile::query()->firstOrCreate(
            ['user_id' => $user->id],
        );

        $today = Carbon::today();

        if ($profile->last_activity_date?->isSameDay($today)) {
            return $profile;
        }

        if ($profile->last_activity_date?->isSameDay($today->copy()->subDay())) {
            $profile->streak_current++;
        } else {
            $profile->streak_current = 1;
        }

        $profile->streak_best = max($profile->streak_best, $profile->streak_current);
        $profile->last_activity_date = $today;
        $profile->save();

        return $profile;
    }

    public function syncGoalMet(User $user, DailyActivity $activity, UserLearningProfile $profile): DailyActivity
    {
        $activity->goal_met = $activity->reviews_completed >= $profile->daily_review_goal
            || $activity->words_added >= $profile->daily_word_goal;

        $activity->save();

        return $activity;
    }

    public function getOrCreateTodayActivity(User $user): DailyActivity
    {
        return DailyActivity::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'activity_date' => Carbon::today(),
            ],
        );
    }
}
