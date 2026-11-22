<?php

namespace App\Services\Vocabulary;

class WordNormalizer
{
    public function normalize(string $word): string
    {
        $normalized = mb_strtolower(trim($word));

        $normalized = preg_replace('/\s+/u', ' ', $normalized) ?? $normalized;

        return preg_replace('/[^\p{L}\p{N}\s\'-]/u', '', $normalized) ?? $normalized;
    }
}
