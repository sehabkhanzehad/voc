<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $achievement_definition_id
 * @property array<string, mixed>|null $metadata
 * @property Carbon $unlocked_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $user
 * @property-read AchievementDefinition $achievementDefinition
 */
#[Fillable([
    'user_id',
    'achievement_definition_id',
    'metadata',
    'unlocked_at',
])]
class UserAchievement extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'unlocked_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<AchievementDefinition, $this>
     */
    public function achievementDefinition(): BelongsTo
    {
        return $this->belongsTo(AchievementDefinition::class);
    }
}
