<?php

namespace App\Http\Controllers\Settings;

use App\Enums\QuizQuestionType;
use App\Http\Controllers\Controller;
use App\Models\UserLearningProfile;
use App\Services\Srs\ReviewScheduler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class LearningSettingsController extends Controller
{
    public function edit(Request $request): Response
    {
        $profile = $request->user()->learningProfile ?? UserLearningProfile::query()->firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        return Inertia::render('settings/learning', [
            'profile' => [
                'daily_word_goal' => $profile->daily_word_goal,
                'daily_review_goal' => $profile->daily_review_goal,
                'max_new_words_per_day' => $profile->max_new_words_per_day,
                'srs_intervals' => $profile->srs_intervals ?? ReviewScheduler::DEFAULT_INTERVALS,
                'preferred_quiz_types' => $profile->preferred_quiz_types ?? [],
                'review_direction' => $profile->review_direction,
                'browser_notifications' => $profile->browser_notifications,
                'focus_timer_enabled' => $profile->focus_timer_enabled,
            ],
            'quizTypes' => array_map(
                static fn (QuizQuestionType $type): string => $type->value,
                QuizQuestionType::cases(),
            ),
            'defaultSrsIntervals' => ReviewScheduler::DEFAULT_INTERVALS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'daily_word_goal' => ['required', 'integer', 'min:1', 'max:100'],
            'daily_review_goal' => ['required', 'integer', 'min:1', 'max:500'],
            'max_new_words_per_day' => ['required', 'integer', 'min:1', 'max:100'],
            'srs_intervals' => ['nullable', 'array', 'min:3', 'max:12'],
            'srs_intervals.*' => ['integer', 'min:0', 'max:365'],
            'preferred_quiz_types' => ['nullable', 'array'],
            'preferred_quiz_types.*' => [Rule::enum(QuizQuestionType::class)],
            'review_direction' => ['required', 'string', Rule::in(['word_to_meaning', 'meaning_to_word'])],
            'browser_notifications' => ['required', 'boolean'],
            'focus_timer_enabled' => ['required', 'boolean'],
        ]);

        $profile = $request->user()->learningProfile ?? UserLearningProfile::query()->create([
            'user_id' => $request->user()->id,
        ]);

        $profile->fill($validated);

        if (empty($validated['srs_intervals'])) {
            $profile->srs_intervals = ReviewScheduler::DEFAULT_INTERVALS;
        }

        $profile->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Learning settings updated.')]);

        return to_route('settings.learning.edit');
    }
}
