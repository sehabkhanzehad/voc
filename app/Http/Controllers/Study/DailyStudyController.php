<?php

namespace App\Http\Controllers\Study;

use App\Http\Controllers\Controller;
use App\Services\Study\DailyStudyFlowOrchestrator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class DailyStudyController extends Controller
{
    public function __construct(
        private DailyStudyFlowOrchestrator $dailyStudyFlowOrchestrator,
    ) {}

    public function show(Request $request): Response
    {
        $flow = $this->dailyStudyFlowOrchestrator->buildFlow($request->user());

        return Inertia::render('study/today', [
            'session' => [
                'id' => $flow['session']->id,
                'current_step' => $flow['current_step'],
                'steps' => $flow['steps'],
                'steps_completed' => $flow['session']->steps_completed ?? [],
                'is_complete' => $flow['session']->is_complete,
                'duration_seconds' => $flow['session']->duration_seconds,
                'started_at' => $flow['session']->started_at?->toIso8601String(),
                'completed_at' => $flow['session']->completed_at?->toIso8601String(),
            ],
            'wordOfDay' => $flow['word_of_day'],
            'dueReviewsCount' => $flow['due_reviews_count'],
        ]);
    }

    public function advance(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'step' => ['required', 'string', Rule::in(DailyStudyFlowOrchestrator::STEPS)],
        ]);

        $session = $this->dailyStudyFlowOrchestrator->getOrCreateSession($request->user());
        $this->dailyStudyFlowOrchestrator->completeStep($request->user(), $session, $validated['step']);

        if ($this->dailyStudyFlowOrchestrator->isComplete($session->fresh())) {
            Inertia::flash('toast', ['type' => 'success', 'message' => __('Daily study flow complete.')]);
        }

        return to_route('study.today');
    }
}
