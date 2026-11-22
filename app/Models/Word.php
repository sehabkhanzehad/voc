<?php

namespace App\Models;

use App\Enums\LearningStatus;
use App\Enums\PartOfSpeech;
use Database\Factories\WordFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $category_id
 * @property int|null $confusable_group_id
 * @property string $word
 * @property string $word_normalized
 * @property string $meaning
 * @property PartOfSpeech|string $part_of_speech
 * @property list<string>|null $examples
 * @property string|null $collocations
 * @property string|null $personal_note
 * @property string|null $mnemonic
 * @property list<string>|null $synonyms
 * @property list<string>|null $antonyms
 * @property string|null $pronunciation_url
 * @property int $difficulty
 * @property bool $is_favorite
 * @property LearningStatus|string $learning_status
 * @property int $srs_stage
 * @property Carbon|null $next_review_at
 * @property string $ease_bucket
 * @property int $lapse_count
 * @property int $correct_streak
 * @property bool $is_leech
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $user
 * @property-read Category|null $category
 * @property-read ConfusableGroup|null $confusableGroup
 * @property-read Collection<int, Tag> $tags
 * @property-read Collection<int, StudyDeck> $studyDecks
 * @property-read Collection<int, WordReview> $wordReviews
 * @property-read Collection<int, QuizAttempt> $quizAttempts
 * @property-read Collection<int, SentenceJournal> $sentenceJournals
 */
#[Fillable([
    'user_id',
    'category_id',
    'confusable_group_id',
    'word',
    'word_normalized',
    'meaning',
    'part_of_speech',
    'examples',
    'collocations',
    'personal_note',
    'mnemonic',
    'synonyms',
    'antonyms',
    'pronunciation_url',
    'difficulty',
    'is_favorite',
    'learning_status',
    'srs_stage',
    'next_review_at',
    'ease_bucket',
    'lapse_count',
    'correct_streak',
    'is_leech',
])]
class Word extends Model
{
    /** @use HasFactory<WordFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'part_of_speech' => PartOfSpeech::class,
            'examples' => 'array',
            'synonyms' => 'array',
            'antonyms' => 'array',
            'is_favorite' => 'boolean',
            'learning_status' => LearningStatus::class,
            'next_review_at' => 'datetime',
            'is_leech' => 'boolean',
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
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<ConfusableGroup, $this>
     */
    public function confusableGroup(): BelongsTo
    {
        return $this->belongsTo(ConfusableGroup::class);
    }

    /**
     * @return BelongsToMany<Tag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * @return BelongsToMany<StudyDeck, $this>
     */
    public function studyDecks(): BelongsToMany
    {
        return $this->belongsToMany(StudyDeck::class)->withPivot('position');
    }

    /**
     * @return HasMany<WordReview, $this>
     */
    public function wordReviews(): HasMany
    {
        return $this->hasMany(WordReview::class);
    }

    /**
     * @return HasMany<QuizAttempt, $this>
     */
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * @return HasMany<SentenceJournal, $this>
     */
    public function sentenceJournals(): HasMany
    {
        return $this->hasMany(SentenceJournal::class);
    }
}
