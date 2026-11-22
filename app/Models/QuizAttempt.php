<?php

namespace App\Models;

use App\Enums\QuizQuestionType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $quiz_session_id
 * @property int $word_id
 * @property QuizQuestionType|string $question_type
 * @property array<string, mixed> $prompt
 * @property string|null $user_answer
 * @property string $correct_answer
 * @property bool $is_correct
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read QuizSession $quizSession
 * @property-read Word $word
 */
#[Fillable([
    'quiz_session_id',
    'word_id',
    'question_type',
    'prompt',
    'user_answer',
    'correct_answer',
    'is_correct',
])]
class QuizAttempt extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'question_type' => QuizQuestionType::class,
            'prompt' => 'array',
            'is_correct' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<QuizSession, $this>
     */
    public function quizSession(): BelongsTo
    {
        return $this->belongsTo(QuizSession::class);
    }

    /**
     * @return BelongsTo<Word, $this>
     */
    public function word(): BelongsTo
    {
        return $this->belongsTo(Word::class);
    }
}
