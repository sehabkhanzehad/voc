<?php

namespace App\Http\Controllers\Practice;

use App\Enums\LearningStatus;
use App\Enums\QuizQuestionType;
use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use App\Models\QuizSession;
use App\Models\Word;
use App\Services\Gamification\AchievementUnlocker;
use App\Services\Gamification\StreakService;
use App\Services\Gamification\XpCalculator;
use App\Services\Practice\QuizGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class PracticeSessionController extends Controller
{
    public function __construct(
        private QuizGenerator $quizGenerator,
        private XpCalculator $xpCalculator,
        private StreakService $streakService,
        private AchievementUnlocker $achievementUnlocker,
    ) {}

    public function index(Request $request): Response
    {
        $user = $request->user();

        $recentSessions = QuizSession::query()
            ->where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn (QuizSession $session): array => [
                'id' => $session->id,
                'mode' => $session->mode,
                'score' => $session->score,
                'total' => $session->total,
                'xp_earned' => $session->xp_earned,
                'completed_at' => $session->completed_at?->toIso8601String(),
                'created_at' => $session->created_at?->toIso8601String(),
            ]);

        $wordPoolCount = Word::query()->where('user_id', $user->id)->count();

        return Inertia::render('practice/index', [
            'recentSessions' => $recentSessions,
            'wordPoolCount' => $wordPoolCount,
            'modes' => ['quick', 'deep', 'category', 'leeches', 'favorites'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'mode' => ['required', 'string', Rule::in(['quick', 'deep', 'category', 'leeches', 'favorites'])],
            'word_count' => ['required', 'integer', 'min:1', 'max:15'],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('user_id', $user->id)),
            ],
            'learning_status' => ['nullable', Rule::enum(LearningStatus::class)],
        ]);

        $wordsQuery = Word::query()->where('user_id', $user->id);

        if ($validated['mode'] === 'leeches') {
            $wordsQuery->where('is_leech', true);
        } elseif ($validated['mode'] === 'favorites') {
            $wordsQuery->where('is_favorite', true);
        }

        if (! empty($validated['category_id'])) {
            $wordsQuery->where('category_id', $validated['category_id']);
        }

        if (! empty($validated['learning_status'])) {
            $wordsQuery->where('learning_status', $validated['learning_status']);
        }

        $words = $wordsQuery
            ->inRandomOrder()
            ->limit($validated['word_count'])
            ->get();

        if ($words->isEmpty()) {
            throw ValidationException::withMessages([
                'word_count' => 'No words match the selected filters.',
            ]);
        }

        $questions = $this->quizGenerator->generate($user, $words);

        $session = QuizSession::query()->create([
            'user_id' => $user->id,
            'mode' => $validated['mode'],
            'filters' => [
                'word_count' => $validated['word_count'],
                'category_id' => $validated['category_id'] ?? null,
                'learning_status' => isset($validated['learning_status'])
                    ? $validated['learning_status']->value
                    : null,
            ],
            'total' => count($questions),
        ]);

        foreach ($questions as $question) {
            $prompt = $question['prompt'];

            if (isset($question['options'])) {
                $prompt['options'] = $question['options'];
            }

            QuizAttempt::query()->create([
                'quiz_session_id' => $session->id,
                'word_id' => $question['word_id'],
                'question_type' => $question['question_type'],
                'prompt' => $prompt,
                'correct_answer' => $question['correct_answer'],
            ]);
        }

        return to_route('practice.sessions.show', $session);
    }

    public function show(Request $request, QuizSession $quizSession): Response
    {
        abort_unless($quizSession->user_id === $request->user()->id, 403);

        $quizSession->load([
            'quizAttempts' => fn ($query) => $query->orderBy('id'),
            'quizAttempts.word:id,word,meaning',
        ]);

        return Inertia::render('practice/session', [
            'session' => [
                'id' => $quizSession->id,
                'mode' => $quizSession->mode,
                'score' => $quizSession->score,
                'total' => $quizSession->total,
                'xp_earned' => $quizSession->xp_earned,
                'completed_at' => $quizSession->completed_at?->toIso8601String(),
            ],
            'attempts' => $quizSession->quizAttempts->map(function (QuizAttempt $attempt): array {
                $prompt = $attempt->prompt;

                if ($attempt->question_type === QuizQuestionType::MultipleChoiceMeaning) {
                    unset($prompt['correct']);
                }

                return [
                    'id' => $attempt->id,
                    'word_id' => $attempt->word_id,
                    'question_type' => $attempt->question_type,
                    'prompt' => $prompt,
                    'user_answer' => $attempt->user_answer,
                    'is_correct' => $attempt->is_correct,
                    'answered' => $attempt->user_answer !== null,
                    'word' => $attempt->word?->only(['id', 'word', 'meaning']),
                ];
            }),
        ]);
    }

    public function answer(Request $request, QuizSession $quizSession): RedirectResponse
    {
        abort_unless($quizSession->user_id === $request->user()->id, 403);

        if ($quizSession->completed_at !== null) {
            throw ValidationException::withMessages([
                'attempt_id' => 'This practice session is already complete.',
            ]);
        }

        $validated = $request->validate([
            'attempt_id' => [
                'required',
                'integer',
                Rule::exists('quiz_attempts', 'id')->where('quiz_session_id', $quizSession->id),
            ],
            'answer' => ['required', 'string', 'max:2000'],
        ]);

        $attempt = QuizAttempt::query()
            ->where('quiz_session_id', $quizSession->id)
            ->whereKey($validated['attempt_id'])
            ->firstOrFail();

        if ($attempt->user_answer !== null) {
            throw ValidationException::withMessages([
                'attempt_id' => 'This question has already been answered.',
            ]);
        }

        $isCorrect = $this->quizGenerator->isCorrect(
            $validated['answer'],
            $attempt->correct_answer,
            $attempt->question_type,
        );

        $attempt->user_answer = $validated['answer'];
        $attempt->is_correct = $isCorrect;
        $attempt->save();

        if ($isCorrect) {
            $quizSession->increment('score');
        }

        $user = $request->user();
        $profile = $user->learningProfile ?? $user->learningProfile()->create();
        $answerXp = $this->xpCalculator->forQuizAnswer($isCorrect);
        $this->xpCalculator->apply($profile, $answerXp);

        $activity = $this->streakService->getOrCreateTodayActivity($user);
        $activity->xp_earned += $answerXp;
        $activity->save();

        return back();
    }

    public function complete(Request $request, QuizSession $quizSession): RedirectResponse
    {
        abort_unless($quizSession->user_id === $request->user()->id, 403);

        if ($quizSession->completed_at !== null) {
            return to_route('practice.index');
        }

        $total = max(1, $quizSession->total);

        $quizXp = $this->xpCalculator->forCompletedQuiz($quizSession->score, $total);
        $quizSession->fill([
            'score' => $quizSession->score,
            'duration_seconds' => $quizSession->created_at
                ? (int) $quizSession->created_at->diffInSeconds(Carbon::now())
                : null,
            'xp_earned' => $quizXp,
            'completed_at' => Carbon::now(),
        ]);
        $quizSession->save();

        $user = $request->user();
        $profile = $user->learningProfile ?? $user->learningProfile()->create();
        $this->xpCalculator->apply($profile, $quizXp);

        $activity = $this->streakService->getOrCreateTodayActivity($user);
        $activity->quizzes_completed++;
        $activity->xp_earned += $quizXp;
        $activity->save();

        $this->streakService->recordActivity($user);
        $this->streakService->syncGoalMet($user, $activity, $profile);
        $this->achievementUnlocker->evaluate($user);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Practice session complete. Score: :score/:total', [
                'score' => $quizSession->score,
                'total' => $total,
            ]),
        ]);

        return to_route('practice.index');
    }
}
