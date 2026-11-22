<?php

namespace App\Services\Srs;

use App\Models\Word;

class LeechDetector
{
    public const LEECH_LAPSE_THRESHOLD = 3;

    public const GRADUATION_CORRECT_STREAK = 3;

    public function syncLeechStatus(Word $word): Word
    {
        if ($word->lapse_count >= self::LEECH_LAPSE_THRESHOLD) {
            $word->is_leech = true;
        }

        if ($word->is_leech && $word->correct_streak >= self::GRADUATION_CORRECT_STREAK) {
            $word->is_leech = false;
            $word->lapse_count = 0;
        }

        return $word;
    }

    public function isLeech(Word $word): bool
    {
        return $word->is_leech || $word->lapse_count >= self::LEECH_LAPSE_THRESHOLD;
    }
}
