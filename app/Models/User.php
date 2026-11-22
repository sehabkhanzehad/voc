<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read UserLearningProfile|null $learningProfile
 * @property-read Collection<int, Word> $words
 * @property-read Collection<int, Category> $categories
 * @property-read Collection<int, Tag> $tags
 * @property-read Collection<int, ConfusableGroup> $confusableGroups
 * @property-read Collection<int, StudyDeck> $studyDecks
 * @property-read Collection<int, WordReview> $wordReviews
 * @property-read Collection<int, QuizSession> $quizSessions
 * @property-read Collection<int, DailyActivity> $dailyActivities
 * @property-read Collection<int, UserAchievement> $userAchievements
 * @property-read Collection<int, StudySession> $studySessions
 * @property-read Collection<int, SentenceJournal> $sentenceJournals
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * @return HasOne<UserLearningProfile, $this>
     */
    public function learningProfile(): HasOne
    {
        return $this->hasOne(UserLearningProfile::class);
    }

    /**
     * @return HasMany<Word, $this>
     */
    public function words(): HasMany
    {
        return $this->hasMany(Word::class);
    }

    /**
     * @return HasMany<Category, $this>
     */
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    /**
     * @return HasMany<Tag, $this>
     */
    public function tags(): HasMany
    {
        return $this->hasMany(Tag::class);
    }

    /**
     * @return HasMany<ConfusableGroup, $this>
     */
    public function confusableGroups(): HasMany
    {
        return $this->hasMany(ConfusableGroup::class);
    }

    /**
     * @return HasMany<StudyDeck, $this>
     */
    public function studyDecks(): HasMany
    {
        return $this->hasMany(StudyDeck::class);
    }

    /**
     * @return HasMany<WordReview, $this>
     */
    public function wordReviews(): HasMany
    {
        return $this->hasMany(WordReview::class);
    }

    /**
     * @return HasMany<QuizSession, $this>
     */
    public function quizSessions(): HasMany
    {
        return $this->hasMany(QuizSession::class);
    }

    /**
     * @return HasMany<DailyActivity, $this>
     */
    public function dailyActivities(): HasMany
    {
        return $this->hasMany(DailyActivity::class);
    }

    /**
     * @return HasMany<UserAchievement, $this>
     */
    public function userAchievements(): HasMany
    {
        return $this->hasMany(UserAchievement::class);
    }

    /**
     * @return HasMany<StudySession, $this>
     */
    public function studySessions(): HasMany
    {
        return $this->hasMany(StudySession::class);
    }

    /**
     * @return HasMany<SentenceJournal, $this>
     */
    public function sentenceJournals(): HasMany
    {
        return $this->hasMany(SentenceJournal::class);
    }
}
