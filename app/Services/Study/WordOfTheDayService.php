<?php

namespace App\Services\Study;

use App\Models\User;
use App\Models\Word;
use Illuminate\Support\Carbon;

class WordOfTheDayService
{
    public function forUser(User $user, ?Carbon $date = null): ?Word
    {
        $date ??= Carbon::today();

        $words = Word::query()
            ->where('user_id', $user->id)
            ->orderBy('id')
            ->get();

        if ($words->isEmpty()) {
            return null;
        }

        $seed = crc32($user->id.'|'.$date->toDateString());
        $index = $seed % $words->count();

        return $words->get($index);
    }
}
