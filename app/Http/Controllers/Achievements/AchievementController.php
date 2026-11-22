<?php

namespace App\Http\Controllers\Achievements;

use App\Http\Controllers\Controller;
use App\Models\AchievementDefinition;
use App\Models\UserAchievement;
use App\Services\Gamification\AchievementUnlocker;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AchievementController extends Controller
{
    public function __construct(
        private AchievementUnlocker $achievementUnlocker,
    ) {}

    public function index(Request $request): Response
    {
        $user = $request->user();

        $unlocked = UserAchievement::query()
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('achievement_definition_id');

        $definitions = AchievementDefinition::query()
            ->orderBy('id')
            ->get()
            ->map(function (AchievementDefinition $definition) use ($user, $unlocked): array {
                $userAchievement = $unlocked->get($definition->id);
                $current = $this->achievementUnlocker->metricValue($user, $definition->rule_key);

                return [
                    'id' => $definition->id,
                    'slug' => $definition->slug,
                    'name' => $definition->name,
                    'description' => $definition->description,
                    'rule_key' => $definition->rule_key,
                    'threshold' => $definition->threshold,
                    'icon' => $definition->icon,
                    'current' => $current,
                    'unlocked' => $userAchievement !== null,
                    'unlocked_at' => $userAchievement?->unlocked_at?->toIso8601String(),
                    'progress' => min(100, (int) floor(($current / max(1, $definition->threshold)) * 100)),
                ];
            });

        return Inertia::render('achievements/index', [
            'achievements' => $definitions,
            'unlockedCount' => $unlocked->count(),
            'totalCount' => $definitions->count(),
        ]);
    }
}
