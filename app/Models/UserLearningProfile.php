<?php

namespace App\Models;

use Database\Factories\UserLearningProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $daily_word_goal
 * @property int $daily_review_goal
 * @property int $max_new_words_per_day
 * @property int $xp
 * @property int $streak_current
 * @property int $streak_best
 * @property Carbon|null $last_activity_date
 * @property list<int>|null $srs_intervals
 * @property list<string>|null $preferred_quiz_types
 * @property string $review_direction
 * @property bool $browser_notifications
 * @property bool $focus_timer_enabled
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $user
 */
#[Fillable([
    'user_id',
    'daily_word_goal',
    'daily_review_goal',
    'max_new_words_per_day',
    'xp',
    'streak_current',
    'streak_best',
    'last_activity_date',
    'srs_intervals',
    'preferred_quiz_types',
    'review_direction',
    'browser_notifications',
    'focus_timer_enabled',
])]
class UserLearningProfile extends Model
{
    /** @use HasFactory<UserLearningProfileFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_activity_date' => 'date',
            'srs_intervals' => 'array',
            'preferred_quiz_types' => 'array',
            'browser_notifications' => 'boolean',
            'focus_timer_enabled' => 'boolean',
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
