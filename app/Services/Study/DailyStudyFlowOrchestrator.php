<?php

namespace App\Services\Study;

use App\Models\StudySession;
use App\Models\User;
use App\Services\Gamification\StreakService;
use App\Services\Srs\DueWordsQuery;
use Illuminate\Support\Carbon;

class DailyStudyFlowOrchestrator
{
    /** @var list<string> */
    public const STEPS = [
        'word_of_day',
        'reviews',
        'new_words',
        'practice',
        'journal',
    ];

    public function __construct(
        private WordOfTheDayService $wordOfTheDayService,
        private DueWordsQuery $dueWordsQuery,
        private StreakService $streakService,
    ) {}

    public function getOrCreateSession(User $user): StudySession
    {
        $session = StudySession::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'session_date' => Carbon::today(),
            ],
            [
                'steps_completed' => [],
                'current_step' => 0,
                'is_complete' => false,
                'duration_seconds' => 0,
                'started_at' => Carbon::now(),
            ],
        );

        if ($session->started_at === null) {
            $session->started_at = Carbon::now();
            $session->save();
        }

        return $session;
    }

    /**
     * @return array{
     *     session: StudySession,
     *     current_step: string,
     *     steps: list<string>,
     *     word_of_day: array<string, mixed>|null,
     *     due_reviews_count: int
     * }
     */
    public function buildFlow(User $user): array
    {
        $session = $this->getOrCreateSession($user);
        $wordOfDay = $this->wordOfTheDayService->forUser($user);

        return [
            'session' => $session,
            'current_step' => $this->currentStepName($session),
            'steps' => self::STEPS,
            'word_of_day' => $wordOfDay?->only(['id', 'word', 'meaning', 'part_of_speech']),
            'due_reviews_count' => $this->dueWordsQuery->count($user),
        ];
    }

    public function completeStep(User $user, StudySession $session, string $step): StudySession
    {
        $completed = $session->steps_completed ?? [];

        if (! in_array($step, $completed, true)) {
            $completed[] = $step;
        }

        $session->steps_completed = $completed;
        $session->current_step = min(count(self::STEPS) - 1, count($completed));

        if (count($completed) >= count(self::STEPS)) {
            $session->is_complete = true;
            $session->completed_at = Carbon::now();

            if ($session->started_at !== null) {
                $session->duration_seconds = (int) $session->started_at->diffInSeconds(Carbon::now());
            }
        }

        $session->save();

        $this->streakService->recordActivity($user);
        $this->streakService->getOrCreateTodayActivity($user);

        return $session->fresh() ?? $session;
    }

    public function currentStepName(StudySession $session): string
    {
        $index = min($session->current_step, count(self::STEPS) - 1);

        return self::STEPS[max(0, $index)];
    }

    public function isComplete(StudySession $session): bool
    {
        return $session->is_complete
            || count($session->steps_completed ?? []) >= count(self::STEPS);
    }
}
