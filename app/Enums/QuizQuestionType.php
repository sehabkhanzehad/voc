<?php

namespace App\Enums;

enum QuizQuestionType: string
{
    case MultipleChoiceMeaning = 'multiple_choice_meaning';
    case TypeMeaning = 'type_meaning';
    case TypeWord = 'type_word';
    case Matching = 'matching';
    case FillBlank = 'fill_blank';
    case SynonymAntonym = 'synonym_antonym';
    case SentenceScramble = 'sentence_scramble';
    case ConfusableContrast = 'confusable_contrast';
}
