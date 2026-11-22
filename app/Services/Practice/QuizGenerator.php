<?php

namespace App\Services\Practice;

use App\Enums\QuizQuestionType;
use App\Models\User;
use App\Models\Word;
use Illuminate\Support\Collection;

class QuizGenerator
{
    private const DEFAULT_OPTION_COUNT = 4;

    public function __construct(
        private AnswerGrader $answerGrader,
    ) {}

    /**
     * @param  Collection<int, Word>  $words
     * @return list<array{
     *     word_id: int,
     *     question_type: QuizQuestionType,
     *     prompt: array<string, mixed>,
     *     correct_answer: string,
     *     options?: list<string>
     * }>
     */
    public function generate(User $user, Collection $words): array
    {
        $pool = Word::query()
            ->where('user_id', $user->id)
            ->whereNotIn('id', $words->pluck('id'))
            ->get(['id', 'word', 'meaning']);

        $questions = [];

        foreach ($words as $word) {
            $questions[] = $this->multipleChoiceMeaningQuestion($word, $pool);
            $questions[] = $this->typeMeaningQuestion($word);
            $questions[] = $this->typeWordQuestion($word);
        }

        shuffle($questions);

        return $questions;
    }

    /**
     * @return array{
     *     word_id: int,
     *     question_type: QuizQuestionType,
     *     prompt: array<string, mixed>,
     *     correct_answer: string,
     *     options: list<string>
     * }
     */
    public function multipleChoiceMeaningQuestion(Word $word, Collection $pool): array
    {
        $distractors = $this->pickDistractors(
            $pool,
            fn (Word $candidate): bool => $candidate->meaning !== $word->meaning,
            fn (Word $candidate): string => $candidate->meaning,
            $word->meaning,
        );

        $options = collect([$word->meaning])
            ->merge($distractors)
            ->shuffle()
            ->values()
            ->all();

        return [
            'word_id' => $word->id,
            'question_type' => QuizQuestionType::MultipleChoiceMeaning,
            'prompt' => [
                'word' => $word->word,
                'part_of_speech' => $word->part_of_speech,
                'instruction' => 'Choose the correct meaning.',
            ],
            'correct_answer' => $word->meaning,
            'options' => $options,
        ];
    }

    /**
     * @return array{
     *     word_id: int,
     *     question_type: QuizQuestionType,
     *     prompt: array<string, mixed>,
     *     correct_answer: string
     * }
     */
    public function typeMeaningQuestion(Word $word): array
    {
        return [
            'word_id' => $word->id,
            'question_type' => QuizQuestionType::TypeMeaning,
            'prompt' => [
                'word' => $word->word,
                'instruction' => 'Type the meaning of this word.',
            ],
            'correct_answer' => $word->meaning,
        ];
    }

    /**
     * @return array{
     *     word_id: int,
     *     question_type: QuizQuestionType,
     *     prompt: array<string, mixed>,
     *     correct_answer: string
     * }
     */
    public function typeWordQuestion(Word $word): array
    {
        return [
            'word_id' => $word->id,
            'question_type' => QuizQuestionType::TypeWord,
            'prompt' => [
                'meaning' => $word->meaning,
                'instruction' => 'Type the word that matches this meaning.',
            ],
            'correct_answer' => $word->word,
        ];
    }

    public function isCorrect(string $submitted, string $correctAnswer, QuizQuestionType $type): bool
    {
        if ($type === QuizQuestionType::MultipleChoiceMeaning) {
            return $this->answerGrader->grade($submitted, $correctAnswer);
        }

        return $this->answerGrader->grade($submitted, $correctAnswer);
    }

    /**
     * @param  Collection<int, Word>  $pool
     * @return list<string>
     */
    private function pickDistractors(
        Collection $pool,
        callable $filter,
        callable $value,
        string $correct,
    ): array {
        $candidates = $pool
            ->filter($filter)
            ->shuffle()
            ->take(self::DEFAULT_OPTION_COUNT - 1)
            ->map(fn (Word $word): string => (string) $value($word))
            ->unique()
            ->values();

        while ($candidates->count() < self::DEFAULT_OPTION_COUNT - 1) {
            $fallback = 'Alternative meaning '.($candidates->count() + 1);

            if ($fallback !== $correct && ! $candidates->contains($fallback)) {
                $candidates->push($fallback);
            }
        }

        return $candidates->all();
    }
}
