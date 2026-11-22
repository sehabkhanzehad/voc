export type LearningStatus = 'new' | 'learning' | 'mastered';

export type PartOfSpeech =
    | 'noun'
    | 'verb'
    | 'adjective'
    | 'adverb'
    | 'phrase'
    | 'other';

export type ReviewRating = 'easy' | 'medium' | 'hard';

export type ReviewDirection = 'word_to_meaning' | 'meaning_to_word';

export type CategoryRef = {
    id: number;
    name: string;
    slug: string;
    color: string | null;
};

export type TagRef = {
    id: number;
    name: string;
    slug: string;
};

export type WordSummary = {
    id: number;
    word: string;
    meaning: string;
    part_of_speech: PartOfSpeech;
    learning_status: LearningStatus;
    is_favorite: boolean;
};

export type Word = WordSummary & {
    category: CategoryRef | null;
    tags: TagRef[];
    examples: string[] | null;
    collocations: string | null;
    personal_note: string | null;
    mnemonic: string | null;
    synonyms: string[] | null;
    antonyms: string[] | null;
    pronunciation_url: string | null;
    difficulty: number;
    srs_stage: number;
    next_review_at: string | null;
    ease_bucket: string;
    lapse_count: number;
    correct_streak: number;
    is_leech: boolean;
    created_at: string | null;
    updated_at: string | null;
};

export type WordFilters = {
    search: string | null;
    category_id: number | null;
    tag_id: number | null;
    learning_status: LearningStatus | null;
    is_favorite: boolean | null;
    is_leech: boolean | null;
    sort: string;
    per_page: number;
};

export type Paginated<T> = {
    data: T[];
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
    meta: {
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
};

export type UserStats = {
    total_words: number;
    new_words: number;
    learning_words: number;
    mastered_words: number;
    due_reviews: number;
    leeches: number;
    favorites: number;
    xp: number;
    streak_current: number;
    streak_best: number;
    daily_word_goal: number;
    daily_review_goal: number;
    reviews_today: number;
    words_added_today: number;
    quizzes_today: number;
    xp_today: number;
    goal_met_today: boolean;
    recent_activity: {
        date: string;
        reviews_completed: number;
        xp_earned: number;
    }[];
};

export type StudySessionState = {
    id: number;
    current_step: string;
    steps: string[];
    steps_completed: string[];
    is_complete: boolean;
    duration_seconds: number;
    started_at?: string | null;
    completed_at?: string | null;
};

export type QuizSessionSummary = {
    id: number;
    mode: string;
    score: number | null;
    total: number;
    xp_earned: number | null;
    completed_at: string | null;
    created_at: string | null;
};

export type QuizAttempt = {
    id: number;
    word_id: number;
    question_type: string;
    prompt: Record<string, unknown>;
    user_answer: string | null;
    is_correct: boolean | null;
    answered: boolean;
    word: WordSummary | null;
};

export type ReviewQueueItem = {
    id: number;
    prompt: string;
    answer_hint: string | null;
    direction: ReviewDirection;
    meta: {
        srs_stage?: number;
        is_leech?: boolean;
        examples?: string[] | null;
    };
};

export type Achievement = {
    id: number;
    slug: string;
    name: string;
    description: string;
    rule_key: string;
    threshold: number;
    icon: string | null;
    current: number;
    unlocked: boolean;
    unlocked_at: string | null;
    progress: number;
};

export type LearningProfile = {
    daily_word_goal: number;
    daily_review_goal: number;
    max_new_words_per_day: number;
    srs_intervals: number[];
    preferred_quiz_types: string[];
    review_direction: ReviewDirection;
    browser_notifications: boolean;
    focus_timer_enabled: boolean;
};