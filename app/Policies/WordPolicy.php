<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Word;

class WordPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Word $word): bool
    {
        return $this->ownsWord($user, $word);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Word $word): bool
    {
        return $this->ownsWord($user, $word);
    }

    public function delete(User $user, Word $word): bool
    {
        return $this->ownsWord($user, $word);
    }

    public function restore(User $user, Word $word): bool
    {
        return $this->ownsWord($user, $word);
    }

    public function forceDelete(User $user, Word $word): bool
    {
        return $this->ownsWord($user, $word);
    }

    private function ownsWord(User $user, Word $word): bool
    {
        return $word->user_id === $user->id;
    }
}
