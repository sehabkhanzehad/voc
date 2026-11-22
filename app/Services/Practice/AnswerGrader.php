<?php

namespace App\Services\Practice;

class AnswerGrader
{
    public function grade(string $submitted, string $expected): bool
    {
        $submittedNormalized = $this->normalize($submitted);
        $expectedNormalized = $this->normalize($expected);

        if ($submittedNormalized === $expectedNormalized) {
            return true;
        }

        if (mb_strlen($expectedNormalized) <= 5) {
            return false;
        }

        return levenshtein($submittedNormalized, $expectedNormalized) <= 1;
    }

    private function normalize(string $value): string
    {
        return mb_strtolower(trim($value));
    }
}
