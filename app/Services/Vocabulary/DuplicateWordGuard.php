<?php

namespace App\Services\Vocabulary;

use App\Models\User;
use App\Models\Word;
use Illuminate\Validation\ValidationException;

class DuplicateWordGuard
{
    public function __construct(
        private WordNormalizer $wordNormalizer,
    ) {}

    public function exists(User $user, string $word, ?int $ignoreWordId = null): bool
    {
        $normalized = $this->wordNormalizer->normalize($word);

        $query = Word::query()
            ->where('user_id', $user->id)
            ->where('word_normalized', $normalized);

        if ($ignoreWordId !== null) {
            $query->whereKeyNot($ignoreWordId);
        }

        return $query->exists();
    }

    /**
     * @throws ValidationException
     */
    public function assertUnique(User $user, string $word, ?int $ignoreWordId = null): void
    {
        if ($this->exists($user, $word, $ignoreWordId)) {
            throw ValidationException::withMessages([
                'word' => 'You already have this word in your vocabulary.',
            ]);
        }
    }
}
