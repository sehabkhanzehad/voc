<?php

namespace App\Enums;

enum LearningStatus: string
{
    case New = 'new';
    case Learning = 'learning';
    case Mastered = 'mastered';
}
