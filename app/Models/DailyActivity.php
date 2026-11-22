<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property Carbon $activity_date
 * @property int $words_added
 * @property int $reviews_completed
 * @property int $quizzes_completed
 * @property int $practice_minutes
 * @property int $xp_earned
 * @property bool $goal_met
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $user
 */
#[Fillable([
    'user_id',
    'activity_date',
    'words_added',
    'reviews_completed',
    'quizzes_completed',
    'practice_minutes',
    'xp_earned',
    'goal_met',
])]
class DailyActivity extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'goal_met' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
