<?php

namespace Database\Seeders;

use App\Enums\LearningStatus;
use App\Enums\PartOfSpeech;
use App\Enums\ReviewRating;
use App\Models\AchievementDefinition;
use App\Models\Category;
use App\Models\DailyActivity;
use App\Models\QuizAttempt;
use App\Models\QuizSession;
use App\Models\StudySession;
use App\Models\Tag;
use App\Models\User;
use App\Models\UserAchievement;
use App\Models\UserLearningProfile;
use App\Models\Word;
use App\Models\WordReview;
use App\Services\Srs\ReviewScheduler;
use App\Services\Vocabulary\WordNormalizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class VocabularyDemoSeeder extends Seeder
{
    /**
     * @var array<string, list<array{0: string, 1: string, 2: string}>>
     */
    private array $wordCatalog = [
        'Academic' => [
            0 => [
                0 => 'abundant',
                1 => 'existing in large quantities',
                2 => 'adjective',
            ],
            1 => [
                0 => 'analyze',
                1 => 'examine in detail',
                2 => 'verb',
            ],
            2 => [
                0 => 'conclude',
                1 => 'reach a decision',
                2 => 'verb',
            ],
            3 => [
                0 => 'criteria',
                1 => 'standards for judgment',
                2 => 'noun',
            ],
            4 => [
                0 => 'data',
                1 => 'facts and statistics',
                2 => 'noun',
            ],
            5 => [
                0 => 'debate',
                1 => 'discuss opposing views',
                2 => 'verb',
            ],
            6 => [
                0 => 'evidence',
                1 => 'proof or support',
                2 => 'noun',
            ],
            7 => [
                0 => 'factor',
                1 => 'element that influences',
                2 => 'noun',
            ],
            8 => [
                0 => 'formula',
                1 => 'set method of solving',
                2 => 'noun',
            ],
            9 => [
                0 => 'hypothesis',
                1 => 'proposed explanation',
                2 => 'noun',
            ],
            10 => [
                0 => 'interpret',
                1 => 'explain meaning',
                2 => 'verb',
            ],
            11 => [
                0 => 'journal',
                1 => 'scholarly publication',
                2 => 'noun',
            ],
            12 => [
                0 => 'lecture',
                1 => 'educational talk',
                2 => 'noun',
            ],
            13 => [
                0 => 'methodology',
                1 => 'system of methods',
                2 => 'noun',
            ],
            14 => [
                0 => 'objective',
                1 => 'unbiased goal',
                2 => 'noun',
            ],
            15 => [
                0 => 'paradigm',
                1 => 'typical example or model',
                2 => 'noun',
            ],
            16 => [
                0 => 'perspective',
                1 => 'point of view',
                2 => 'noun',
            ],
            17 => [
                0 => 'publish',
                1 => 'make publicly available',
                2 => 'verb',
            ],
            18 => [
                0 => 'qualitative',
                1 => 'based on quality',
                2 => 'adjective',
            ],
            19 => [
                0 => 'quantitative',
                1 => 'based on quantity',
                2 => 'adjective',
            ],
            20 => [
                0 => 'relevant',
                1 => 'closely connected',
                2 => 'adjective',
            ],
            21 => [
                0 => 'research',
                1 => 'systematic investigation',
                2 => 'noun',
            ],
            22 => [
                0 => 'source',
                1 => 'origin of information',
                2 => 'noun',
            ],
            23 => [
                0 => 'statistic',
                1 => 'numerical fact',
                2 => 'noun',
            ],
            24 => [
                0 => 'summarize',
                1 => 'give a brief statement',
                2 => 'verb',
            ],
            25 => [
                0 => 'theory',
                1 => 'system of ideas',
                2 => 'noun',
            ],
            26 => [
                0 => 'thesis',
                1 => 'main proposition',
                2 => 'noun',
            ],
            27 => [
                0 => 'valid',
                1 => 'logically sound',
                2 => 'adjective',
            ],
            28 => [
                0 => 'variable',
                1 => 'changeable element',
                2 => 'noun',
            ],
            29 => [
                0 => 'vocabulary',
                1 => 'body of words',
                2 => 'noun',
            ],
        ],
        'Business' => [
            0 => [
                0 => 'revenue',
                1 => 'income from sales',
                2 => 'noun',
            ],
            1 => [
                0 => 'stakeholder',
                1 => 'party with an interest',
                2 => 'noun',
            ],
            2 => [
                0 => 'margin',
                1 => 'difference between cost and price',
                2 => 'noun',
            ],
            3 => [
                0 => 'forecast',
                1 => 'prediction of future performance',
                2 => 'noun',
            ],
            4 => [
                0 => 'negotiate',
                1 => 'discuss to reach agreement',
                2 => 'verb',
            ],
            5 => [
                0 => 'invoice',
                1 => 'bill for goods or services',
                2 => 'noun',
            ],
            6 => [
                0 => 'compliance',
                1 => 'adherence to rules',
                2 => 'noun',
            ],
            7 => [
                0 => 'acquisition',
                1 => 'company purchase',
                2 => 'noun',
            ],
            8 => [
                0 => 'leverage',
                1 => 'use something to advantage',
                2 => 'verb',
            ],
            9 => [
                0 => 'portfolio',
                1 => 'collection of investments',
                2 => 'noun',
            ],
            10 => [
                0 => 'quarter',
                1 => 'three-month period',
                2 => 'noun',
            ],
            11 => [
                0 => 'sustainable',
                1 => 'able to continue over time',
                2 => 'adjective',
            ],
            12 => [
                0 => 'valuation',
                1 => 'estimated worth',
                2 => 'noun',
            ],
            13 => [
                0 => 'pipeline',
                1 => 'sequence of deals',
                2 => 'noun',
            ],
            14 => [
                0 => 'benchmark',
                1 => 'standard for comparison',
                2 => 'noun',
            ],
            15 => [
                0 => 'outsource',
                1 => 'delegate externally',
                2 => 'verb',
            ],
            16 => [
                0 => 'profit',
                1 => 'financial gain',
                2 => 'noun',
            ],
            17 => [
                0 => 'budget',
                1 => 'spending plan',
                2 => 'noun',
            ],
            18 => [
                0 => 'merger',
                1 => 'combination of companies',
                2 => 'noun',
            ],
            19 => [
                0 => 'equity',
                1 => 'ownership interest',
                2 => 'noun',
            ],
            20 => [
                0 => 'audit',
                1 => 'official examination',
                2 => 'noun',
            ],
            21 => [
                0 => 'overhead',
                1 => 'ongoing business expense',
                2 => 'noun',
            ],
            22 => [
                0 => 'dividend',
                1 => 'shareholder payment',
                2 => 'noun',
            ],
            23 => [
                0 => 'liability',
                1 => 'financial obligation',
                2 => 'noun',
            ],
            24 => [
                0 => 'asset',
                1 => 'valuable resource',
                2 => 'noun',
            ],
            25 => [
                0 => 'turnover',
                1 => 'rate of employees leaving',
                2 => 'noun',
            ],
            26 => [
                0 => 'vendor',
                1 => 'supplier of goods',
                2 => 'noun',
            ],
            27 => [
                0 => 'client',
                1 => 'customer receiving service',
                2 => 'noun',
            ],
            28 => [
                0 => 'deadline',
                1 => 'final due date',
                2 => 'noun',
            ],
            29 => [
                0 => 'workflow',
                1 => 'sequence of tasks',
                2 => 'noun',
            ],
        ],
        'Daily Life' => [
            0 => [
                0 => 'groceries',
                1 => 'food items bought at store',
                2 => 'noun',
            ],
            1 => [
                0 => 'neighbor',
                1 => 'person living nearby',
                2 => 'noun',
            ],
            2 => [
                0 => 'appointment',
                1 => 'scheduled meeting',
                2 => 'noun',
            ],
            3 => [
                0 => 'routine',
                1 => 'regular sequence of actions',
                2 => 'noun',
            ],
            4 => [
                0 => 'laundry',
                1 => 'clothes to wash',
                2 => 'noun',
            ],
            5 => [
                0 => 'commute',
                1 => 'daily travel to work',
                2 => 'noun',
            ],
            6 => [
                0 => 'furniture',
                1 => 'movable household items',
                2 => 'noun',
            ],
            7 => [
                0 => 'receipt',
                1 => 'proof of payment',
                2 => 'noun',
            ],
            8 => [
                0 => 'suburb',
                1 => 'residential area outside city',
                2 => 'noun',
            ],
            9 => [
                0 => 'household',
                1 => 'people living together',
                2 => 'noun',
            ],
            10 => [
                0 => 'utility',
                1 => 'essential service',
                2 => 'noun',
            ],
            11 => [
                0 => 'maintenance',
                1 => 'upkeep work',
                2 => 'noun',
            ],
            12 => [
                0 => 'pantry',
                1 => 'storage for food',
                2 => 'noun',
            ],
            13 => [
                0 => 'errand',
                1 => 'short necessary trip',
                2 => 'noun',
            ],
            14 => [
                0 => 'garage',
                1 => 'building for vehicles',
                2 => 'noun',
            ],
            15 => [
                0 => 'budgeting',
                1 => 'planning spending',
                2 => 'noun',
            ],
            16 => [
                0 => 'recycle',
                1 => 'process used materials again',
                2 => 'verb',
            ],
            17 => [
                0 => 'donate',
                1 => 'give without charge',
                2 => 'verb',
            ],
            18 => [
                0 => 'volunteer',
                1 => 'offer help freely',
                2 => 'verb',
            ],
            19 => [
                0 => 'chore',
                1 => 'regular household task',
                2 => 'noun',
            ],
            20 => [
                0 => 'schedule',
                1 => 'planned timetable',
                2 => 'noun',
            ],
            21 => [
                0 => 'habit',
                1 => 'regular behavior pattern',
                2 => 'noun',
            ],
            22 => [
                0 => 'balance',
                1 => 'even distribution of time',
                2 => 'noun',
            ],
            23 => [
                0 => 'convenient',
                1 => 'easy and useful',
                2 => 'adjective',
            ],
            24 => [
                0 => 'affordable',
                1 => 'reasonably priced',
                2 => 'adjective',
            ],
            25 => [
                0 => 'reliable',
                1 => 'dependable',
                2 => 'adjective',
            ],
            26 => [
                0 => 'spacious',
                1 => 'having ample space',
                2 => 'adjective',
            ],
            27 => [
                0 => 'cozy',
                1 => 'comfortably warm',
                2 => 'adjective',
            ],
            28 => [
                0 => 'crowded',
                1 => 'full of people',
                2 => 'adjective',
            ],
            29 => [
                0 => 'remodel',
                1 => 'change structure of home',
                2 => 'verb',
            ],
        ],
        'Travel' => [
            0 => [
                0 => 'itinerary',
                1 => 'planned route',
                2 => 'noun',
            ],
            1 => [
                0 => 'luggage',
                1 => 'bags for travel',
                2 => 'noun',
            ],
            2 => [
                0 => 'boarding',
                1 => 'entering a vehicle',
                2 => 'noun',
            ],
            3 => [
                0 => 'destination',
                1 => 'place being traveled to',
                2 => 'noun',
            ],
            4 => [
                0 => 'passport',
                1 => 'identity travel document',
                2 => 'noun',
            ],
            5 => [
                0 => 'visa',
                1 => 'travel authorization',
                2 => 'noun',
            ],
            6 => [
                0 => 'customs',
                1 => 'border inspection',
                2 => 'noun',
            ],
            7 => [
                0 => 'terminal',
                1 => 'travel building',
                2 => 'noun',
            ],
            8 => [
                0 => 'delay',
                1 => 'late departure',
                2 => 'noun',
            ],
            9 => [
                0 => 'layover',
                1 => 'stop between flights',
                2 => 'noun',
            ],
            10 => [
                0 => 'backpack',
                1 => 'bag carried on back',
                2 => 'noun',
            ],
            11 => [
                0 => 'reservation',
                1 => 'booked arrangement',
                2 => 'noun',
            ],
            12 => [
                0 => 'hostel',
                1 => 'budget lodging',
                2 => 'noun',
            ],
            13 => [
                0 => 'landmark',
                1 => 'recognizable place',
                2 => 'noun',
            ],
            14 => [
                0 => 'currency',
                1 => 'money of a country',
                2 => 'noun',
            ],
            15 => [
                0 => 'exchange',
                1 => 'swap one currency for another',
                2 => 'verb',
            ],
            16 => [
                0 => 'adventure',
                1 => 'exciting experience',
                2 => 'noun',
            ],
            17 => [
                0 => 'excursion',
                1 => 'short trip',
                2 => 'noun',
            ],
            18 => [
                0 => 'remote',
                1 => 'far from cities',
                2 => 'adjective',
            ],
            19 => [
                0 => 'scenic',
                1 => 'beautiful to see',
                2 => 'adjective',
            ],
            20 => [
                0 => 'tourist',
                1 => 'person visiting for pleasure',
                2 => 'noun',
            ],
            21 => [
                0 => 'guidebook',
                1 => 'travel reference',
                2 => 'noun',
            ],
            22 => [
                0 => 'jetlag',
                1 => 'fatigue after long flight',
                2 => 'noun',
            ],
            23 => [
                0 => 'souvenir',
                1 => 'travel memento',
                2 => 'noun',
            ],
            24 => [
                0 => 'explore',
                1 => 'travel through to learn',
                2 => 'verb',
            ],
            25 => [
                0 => 'navigate',
                1 => 'find direction',
                2 => 'verb',
            ],
            26 => [
                0 => 'unpack',
                1 => 'remove items from luggage',
                2 => 'verb',
            ],
            27 => [
                0 => 'depart',
                1 => 'leave a place',
                2 => 'verb',
            ],
            28 => [
                0 => 'arrive',
                1 => 'reach a destination',
                2 => 'verb',
            ],
            29 => [
                0 => 'abroad',
                1 => 'in a foreign country',
                2 => 'adverb',
            ],
        ],
        'Technology' => [
            0 => [
                0 => 'algorithm',
                1 => 'step-by-step procedure',
                2 => 'noun',
            ],
            1 => [
                0 => 'bandwidth',
                1 => 'data transfer capacity',
                2 => 'noun',
            ],
            2 => [
                0 => 'cache',
                1 => 'temporary storage',
                2 => 'noun',
            ],
            3 => [
                0 => 'database',
                1 => 'organized data collection',
                2 => 'noun',
            ],
            4 => [
                0 => 'encryption',
                1 => 'data protection method',
                2 => 'noun',
            ],
            5 => [
                0 => 'framework',
                1 => 'software foundation',
                2 => 'noun',
            ],
            6 => [
                0 => 'interface',
                1 => 'point of interaction',
                2 => 'noun',
            ],
            7 => [
                0 => 'latency',
                1 => 'communication delay',
                2 => 'noun',
            ],
            8 => [
                0 => 'metadata',
                1 => 'data about data',
                2 => 'noun',
            ],
            9 => [
                0 => 'network',
                1 => 'connected systems',
                2 => 'noun',
            ],
            10 => [
                0 => 'protocol',
                1 => 'communication rules',
                2 => 'noun',
            ],
            11 => [
                0 => 'server',
                1 => 'computer providing services',
                2 => 'noun',
            ],
            12 => [
                0 => 'software',
                1 => 'programs and applications',
                2 => 'noun',
            ],
            13 => [
                0 => 'hardware',
                1 => 'physical computer components',
                2 => 'noun',
            ],
            14 => [
                0 => 'debug',
                1 => 'find and fix errors',
                2 => 'verb',
            ],
            15 => [
                0 => 'deploy',
                1 => 'release to production',
                2 => 'verb',
            ],
            16 => [
                0 => 'integrate',
                1 => 'combine systems',
                2 => 'verb',
            ],
            17 => [
                0 => 'optimize',
                1 => 'make as effective as possible',
                2 => 'verb',
            ],
            18 => [
                0 => 'authenticate',
                1 => 'verify identity',
                2 => 'verb',
            ],
            19 => [
                0 => 'backup',
                1 => 'copy for recovery',
                2 => 'noun',
            ],
            20 => [
                0 => 'cloud',
                1 => 'remote internet storage',
                2 => 'noun',
            ],
            21 => [
                0 => 'pixel',
                1 => 'image element',
                2 => 'noun',
            ],
            22 => [
                0 => 'responsive',
                1 => 'adapts to screen size',
                2 => 'adjective',
            ],
            23 => [
                0 => 'scalable',
                1 => 'handles growth well',
                2 => 'adjective',
            ],
            24 => [
                0 => 'secure',
                1 => 'protected from threats',
                2 => 'adjective',
            ],
            25 => [
                0 => 'wireless',
                1 => 'without physical cables',
                2 => 'adjective',
            ],
            26 => [
                0 => 'digital',
                1 => 'using electronic technology',
                2 => 'adjective',
            ],
            27 => [
                0 => 'virtual',
                1 => 'existing in software',
                2 => 'adjective',
            ],
            28 => [
                0 => 'version',
                1 => 'specific software release',
                2 => 'noun',
            ],
            29 => [
                0 => 'update',
                1 => 'newer release',
                2 => 'noun',
            ],
        ],
        'Health' => [
            0 => [
                0 => 'symptom',
                1 => 'sign of illness',
                2 => 'noun',
            ],
            1 => [
                0 => 'nutrition',
                1 => 'process of nourishing body',
                2 => 'noun',
            ],
            2 => [
                0 => 'hydration',
                1 => 'maintaining fluid levels',
                2 => 'noun',
            ],
            3 => [
                0 => 'exercise',
                1 => 'physical activity for fitness',
                2 => 'noun',
            ],
            4 => [
                0 => 'immunity',
                1 => 'body defense system',
                2 => 'noun',
            ],
            5 => [
                0 => 'therapy',
                1 => 'treatment for recovery',
                2 => 'noun',
            ],
            6 => [
                0 => 'diagnosis',
                1 => 'identification of illness',
                2 => 'noun',
            ],
            7 => [
                0 => 'prescription',
                1 => 'doctor medication order',
                2 => 'noun',
            ],
            8 => [
                0 => 'allergy',
                1 => 'immune reaction',
                2 => 'noun',
            ],
            9 => [
                0 => 'chronic',
                1 => 'long-lasting condition',
                2 => 'adjective',
            ],
            10 => [
                0 => 'acute',
                1 => 'severe but short-term',
                2 => 'adjective',
            ],
            11 => [
                0 => 'vaccine',
                1 => 'preventive medicine',
                2 => 'noun',
            ],
            12 => [
                0 => 'wellness',
                1 => 'state of good health',
                2 => 'noun',
            ],
            13 => [
                0 => 'hygiene',
                1 => 'cleanliness practices',
                2 => 'noun',
            ],
            14 => [
                0 => 'calories',
                1 => 'energy units in food',
                2 => 'noun',
            ],
            15 => [
                0 => 'protein',
                1 => 'essential nutrient',
                2 => 'noun',
            ],
            16 => [
                0 => 'stretch',
                1 => 'extend muscles gently',
                2 => 'verb',
            ],
            17 => [
                0 => 'recover',
                1 => 'return to health',
                2 => 'verb',
            ],
            18 => [
                0 => 'breathe',
                1 => 'take air into lungs',
                2 => 'verb',
            ],
            19 => [
                0 => 'pulse',
                1 => 'heart rate',
                2 => 'noun',
            ],
            20 => [
                0 => 'fatigue',
                1 => 'extreme tiredness',
                2 => 'noun',
            ],
            21 => [
                0 => 'stress',
                1 => 'mental or emotional strain',
                2 => 'noun',
            ],
            22 => [
                0 => 'mobility',
                1 => 'ability to move freely',
                2 => 'noun',
            ],
            23 => [
                0 => 'posture',
                1 => 'body alignment',
                2 => 'noun',
            ],
            24 => [
                0 => 'recovery',
                1 => 'return to wellness after strain',
                2 => 'noun',
            ],
            25 => [
                0 => 'checkup',
                1 => 'medical examination',
                2 => 'noun',
            ],
            26 => [
                0 => 'intake',
                1 => 'amount consumed',
                2 => 'noun',
            ],
            27 => [
                0 => 'moderate',
                1 => 'not extreme',
                2 => 'adjective',
            ],
            28 => [
                0 => 'nutritious',
                1 => 'providing nourishment',
                2 => 'adjective',
            ],
            29 => [
                0 => 'restful',
                1 => 'promoting rest',
                2 => 'adjective',
            ],
        ],
    ];

    public function run(): void
    {
        $user = User::query()->where('email', 'you@local.test')->firstOrFail();
        $normalizer = app(WordNormalizer::class);
        $intervals = ReviewScheduler::DEFAULT_INTERVALS;

        $this->seedAchievementDefinitions();
        $this->seedProfile($user);

        $tags = $this->seedTags($user);
        $categories = $this->seedCategories($user);

        $words = $this->seedWords($user, $categories, $tags, $normalizer, $intervals);
        $this->seedReviews($user, $words);
        $this->seedDailyActivities($user);
        $this->seedStudySession($user);
        $this->seedQuizSession($user, $words->take(5));
        $this->seedUserAchievements($user);
    }

    private function seedAchievementDefinitions(): void
    {
        $definitions = [
            ['slug' => 'first-word', 'name' => 'First Word', 'description' => 'Add your first vocabulary word.', 'rule_key' => 'words_added', 'threshold' => 1, 'icon' => 'sparkles'],
            ['slug' => 'word-collector', 'name' => 'Word Collector', 'description' => 'Build a collection of 50 words.', 'rule_key' => 'words_added', 'threshold' => 50, 'icon' => 'book'],
            ['slug' => 'lexicon-builder', 'name' => 'Lexicon Builder', 'description' => 'Reach 150 words in your library.', 'rule_key' => 'words_added', 'threshold' => 150, 'icon' => 'library'],
            ['slug' => 'first-review', 'name' => 'First Review', 'description' => 'Complete your first review.', 'rule_key' => 'reviews_completed', 'threshold' => 1, 'icon' => 'check'],
            ['slug' => 'reviewer', 'name' => 'Reviewer', 'description' => 'Complete 100 reviews.', 'rule_key' => 'reviews_completed', 'threshold' => 100, 'icon' => 'repeat'],
            ['slug' => 'quiz-starter', 'name' => 'Quiz Starter', 'description' => 'Finish your first practice quiz.', 'rule_key' => 'quizzes_completed', 'threshold' => 1, 'icon' => 'play'],
            ['slug' => 'streak-three', 'name' => '3-Day Streak', 'description' => 'Study three days in a row.', 'rule_key' => 'streak_days', 'threshold' => 3, 'icon' => 'flame'],
            ['slug' => 'streak-seven', 'name' => '7-Day Streak', 'description' => 'Study seven days in a row.', 'rule_key' => 'streak_days', 'threshold' => 7, 'icon' => 'fire'],
            ['slug' => 'xp-milestone', 'name' => 'XP Hunter', 'description' => 'Earn 500 total XP.', 'rule_key' => 'xp_total', 'threshold' => 500, 'icon' => 'star'],
            ['slug' => 'mastery', 'name' => 'Mastery Path', 'description' => 'Master 25 words.', 'rule_key' => 'mastered_words', 'threshold' => 25, 'icon' => 'crown'],
        ];

        foreach ($definitions as $definition) {
            AchievementDefinition::query()->updateOrCreate(
                ['slug' => $definition['slug']],
                $definition,
            );
        }
    }

    private function seedProfile(User $user): UserLearningProfile
    {
        return UserLearningProfile::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'daily_word_goal' => 8,
                'daily_review_goal' => 25,
                'max_new_words_per_day' => 12,
                'xp' => 1240,
                'streak_current' => 5,
                'streak_best' => 12,
                'last_activity_date' => Carbon::today(),
                'review_direction' => 'word_to_meaning',
                'preferred_quiz_types' => ['multiple_choice_meaning', 'type_meaning'],
                'browser_notifications' => false,
                'focus_timer_enabled' => true,
            ],
        );
    }

    /**
     * @return array<string, Tag>
     */
    private function seedTags(User $user): array
    {
        $tagNames = ['exam', 'core', 'work', 'listening', 'speaking', 'reading', 'writing', 'formal', 'idiom', 'priority'];
        $tags = [];

        foreach ($tagNames as $name) {
            $tags[$name] = Tag::query()->updateOrCreate(
                ['user_id' => $user->id, 'slug' => Str::slug($name)],
                ['name' => $name],
            );
        }

        return $tags;
    }

    /**
     * @return array<string, Category>
     */
    private function seedCategories(User $user): array
    {
        $definitions = [
            ['name' => 'Academic', 'color' => '#3B82F6'],
            ['name' => 'Business', 'color' => '#10B981'],
            ['name' => 'Daily Life', 'color' => '#F59E0B'],
            ['name' => 'Travel', 'color' => '#8B5CF6'],
            ['name' => 'Technology', 'color' => '#EC4899'],
            ['name' => 'Health', 'color' => '#14B8A6'],
        ];

        $categories = [];

        foreach ($definitions as $definition) {
            $categories[$definition['name']] = Category::query()->updateOrCreate(
                ['user_id' => $user->id, 'slug' => Str::slug($definition['name'])],
                ['name' => $definition['name'], 'color' => $definition['color']],
            );
        }

        return $categories;
    }

    /**
     * @param  array<string, Category>  $categories
     * @param  array<string, Tag>  $tags
     * @param  list<int>  $intervals
     * @return Collection<int, Word>
     */
    private function seedWords(User $user, array $categories, array $tags, WordNormalizer $normalizer, array $intervals)
    {
        $words = collect();
        $index = 0;
        $tagKeys = array_keys($tags);

        foreach ($this->wordCatalog as $categoryName => $entries) {
            $category = $categories[$categoryName];

            foreach ($entries as $entry) {
                [$lemma, $meaning, $partOfSpeech] = $entry;
                $part = PartOfSpeech::tryFrom($partOfSpeech) ?? PartOfSpeech::Other;
                $srs = $this->srsStateForIndex($index, $intervals);

                $word = Word::query()->updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'word_normalized' => $normalizer->normalize($lemma),
                    ],
                    [
                        'category_id' => $category->id,
                        'word' => $lemma,
                        'meaning' => $meaning,
                        'part_of_speech' => $part,
                        'examples' => ["Use {$lemma} in a sentence during practice."],
                        'difficulty' => ($index % 5) + 1,
                        'is_favorite' => $index % 11 === 0,
                        'learning_status' => $srs['learning_status'],
                        'srs_stage' => $srs['srs_stage'],
                        'next_review_at' => $srs['next_review_at'],
                        'ease_bucket' => $srs['ease_bucket'],
                        'lapse_count' => $srs['lapse_count'],
                        'correct_streak' => $srs['correct_streak'],
                        'is_leech' => $srs['is_leech'],
                    ],
                );

                $assignedTags = collect([
                    $tagKeys[$index % count($tagKeys)],
                    $tagKeys[($index + 3) % count($tagKeys)],
                ])->unique();

                $word->tags()->sync(
                    $assignedTags->map(fn (string $key): int => $tags[$key]->id)->all(),
                );

                $words->push($word);
                $index++;
            }
        }

        return $words;
    }

    /**
     * @param  list<int>  $intervals
     * @return array{
     *     learning_status: LearningStatus,
     *     srs_stage: int,
     *     next_review_at: Carbon|null,
     *     ease_bucket: string,
     *     lapse_count: int,
     *     correct_streak: int,
     *     is_leech: bool
     * }
     */
    private function srsStateForIndex(int $index, array $intervals): array
    {
        if ($index % 17 === 0) {
            return [
                'learning_status' => LearningStatus::Learning,
                'srs_stage' => 1,
                'next_review_at' => Carbon::now()->subHours(2),
                'ease_bucket' => ReviewRating::Hard->value,
                'lapse_count' => 3,
                'correct_streak' => 0,
                'is_leech' => true,
            ];
        }

        if ($index % 4 === 0) {
            return [
                'learning_status' => LearningStatus::New,
                'srs_stage' => 0,
                'next_review_at' => null,
                'ease_bucket' => ReviewRating::Medium->value,
                'lapse_count' => 0,
                'correct_streak' => 0,
                'is_leech' => false,
            ];
        }

        if ($index % 5 === 0) {
            $stage = 5;

            return [
                'learning_status' => LearningStatus::Mastered,
                'srs_stage' => $stage,
                'next_review_at' => Carbon::now()->addDays($intervals[$stage]),
                'ease_bucket' => ReviewRating::Easy->value,
                'lapse_count' => 0,
                'correct_streak' => 6,
                'is_leech' => false,
            ];
        }

        $stage = ($index % 4) + 1;

        return [
            'learning_status' => LearningStatus::Learning,
            'srs_stage' => $stage,
            'next_review_at' => Carbon::now()->subHours($index % 48),
            'ease_bucket' => ReviewRating::Medium->value,
            'lapse_count' => $index % 7 === 0 ? 1 : 0,
            'correct_streak' => ($index % 3) + 1,
            'is_leech' => false,
        ];
    }

    /** @param Collection<int, Word> $words */
    private function seedReviews(User $user, $words): void
    {
        $sample = $words->filter(fn (Word $word): bool => $word->srs_stage > 0)->take(80);

        foreach ($sample as $offset => $word) {
            $rating = ReviewRating::cases()[$offset % 3];
            $wasCorrect = ! $word->is_leech;

            WordReview::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'word_id' => $word->id,
                    'reviewed_at' => Carbon::now()->subDays((int) floor($offset / 4))->subHours($offset % 6),
                ],
                [
                    'rating' => $rating->value,
                    'stage_before' => max(0, $word->srs_stage - 1),
                    'stage_after' => $word->srs_stage,
                    'confidence' => ($offset % 5) + 1,
                    'was_correct' => $wasCorrect,
                ],
            );
        }
    }

    private function seedDailyActivities(User $user): void
    {
        for ($daysAgo = 13; $daysAgo >= 0; $daysAgo--) {
            $date = Carbon::today()->subDays($daysAgo);
            $reviews = 12 + ($daysAgo % 7) * 2;
            $wordsAdded = $daysAgo % 4;
            $quizzes = $daysAgo % 3 === 0 ? 1 : 0;
            $xp = $reviews * 8 + $wordsAdded * 10 + $quizzes * 25;

            DailyActivity::query()->updateOrCreate(
                ['user_id' => $user->id, 'activity_date' => $date],
                [
                    'words_added' => $wordsAdded,
                    'reviews_completed' => $reviews,
                    'quizzes_completed' => $quizzes,
                    'practice_minutes' => 10 + ($daysAgo % 5) * 3,
                    'xp_earned' => $xp,
                    'goal_met' => $reviews >= 20 || $wordsAdded >= 5,
                ],
            );
        }
    }

    private function seedStudySession(User $user): void
    {
        StudySession::query()->updateOrCreate(
            ['user_id' => $user->id, 'session_date' => Carbon::today()],
            [
                'steps_completed' => ['word_of_day', 'reviews'],
                'current_step' => 2,
                'is_complete' => false,
                'duration_seconds' => 420,
                'started_at' => Carbon::now()->subMinutes(14),
            ],
        );
    }

    /** @param Collection<int, Word> $words */
    private function seedQuizSession(User $user, $words): void
    {
        if ($words->isEmpty()) {
            return;
        }

        $session = QuizSession::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'completed_at' => Carbon::today()->subDay()->endOfDay(),
            ],
            [
                'mode' => 'quick',
                'filters' => ['word_count' => $words->count()],
                'score' => $words->count() - 1,
                'total' => $words->count(),
                'duration_seconds' => 300,
                'xp_earned' => 42,
            ],
        );

        foreach ($words->values() as $offset => $word) {
            QuizAttempt::query()->updateOrCreate(
                [
                    'quiz_session_id' => $session->id,
                    'word_id' => $word->id,
                    'question_type' => 'type_meaning',
                ],
                [
                    'prompt' => ['word' => $word->word, 'instruction' => 'Type the meaning of this word.'],
                    'user_answer' => $offset === 0 ? 'incorrect answer' : $word->meaning,
                    'correct_answer' => $word->meaning,
                    'is_correct' => $offset !== 0,
                ],
            );
        }
    }

    private function seedUserAchievements(User $user): void
    {
        $unlockSlugs = ['first-word', 'word-collector', 'lexicon-builder', 'first-review', 'quiz-starter'];

        $definitions = AchievementDefinition::query()
            ->whereIn('slug', $unlockSlugs)
            ->get();

        foreach ($definitions as $definition) {
            UserAchievement::query()->updateOrCreate(
                ['user_id' => $user->id, 'achievement_definition_id' => $definition->id],
                [
                    'metadata' => ['seeded' => true],
                    'unlocked_at' => Carbon::now()->subDays(3),
                ],
            );
        }
    }
}
