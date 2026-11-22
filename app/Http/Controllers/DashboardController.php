<?php

namespace App\Http\Controllers;

use App\Services\Analytics\StatsAggregator;
use App\Services\Study\DailyStudyFlowOrchestrator;
use App\Services\Study\WordOfTheDayService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(
        Request $request,
        StatsAggregator $statsAggregator,
        WordOfTheDayService $wordOfTheDayService,
        DailyStudyFlowOrchestrator $dailyStudyFlowOrchestrator,
    ): Response {
        $user = $request->user();

        $studyFlow = $dailyStudyFlowOrchestrator->buildFlow($user);
        $wordOfTheDay = $wordOfTheDayService->forUser($user);

        return Inertia::render('dashboard', [
            'stats' => $statsAggregator->forUser($user),
            'wordOfTheDay' => $wordOfTheDay?->only([
                'id',
                'word',
                'meaning',
                'part_of_speech',
                'learning_status',
                'is_favorite',
            ]),
            'dueReviewsCount' => $studyFlow['due_reviews_count'],
            'studySession' => [
                'id' => $studyFlow['session']->id,
                'current_step' => $studyFlow['current_step'],
                'steps' => $studyFlow['steps'],
                'steps_completed' => $studyFlow['session']->steps_completed ?? [],
                'is_complete' => $studyFlow['session']->is_complete,
                'duration_seconds' => $studyFlow['session']->duration_seconds,
            ],
        ]);
    }
}
