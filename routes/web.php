<?php

use App\Http\Controllers\Achievements\AchievementController;
use App\Http\Controllers\Analytics\AnalyticsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Practice\PracticeSessionController;
use App\Http\Controllers\Review\ReviewController;
use App\Http\Controllers\Settings\ExportImportController;
use App\Http\Controllers\Settings\LearningSettingsController;
use App\Http\Controllers\Study\DailyStudyController;
use App\Http\Controllers\Vocabulary\CategoryController;
use App\Http\Controllers\Vocabulary\WordController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', LogoutController::class)->name('logout');

    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::resource('vocabulary', WordController::class)->except(['show']);
    Route::patch('vocabulary/{word}/favorite', [WordController::class, 'toggleFavorite'])->name('vocabulary.favorite');
    Route::post('vocabulary/{word}/graduate-leech', [WordController::class, 'graduateLeech'])->name('vocabulary.graduate-leech');
    Route::post('vocabulary/{word}/reset-progress', [WordController::class, 'resetProgress'])->name('vocabulary.reset-progress');

    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('practice', [PracticeSessionController::class, 'index'])->name('practice.index');
    Route::post('practice/sessions', [PracticeSessionController::class, 'store'])->name('practice.sessions.store');
    Route::get('practice/sessions/{quizSession}', [PracticeSessionController::class, 'show'])->name('practice.sessions.show');
    Route::post('practice/sessions/{quizSession}/answer', [PracticeSessionController::class, 'answer'])->name('practice.sessions.answer');
    Route::post('practice/sessions/{quizSession}/complete', [PracticeSessionController::class, 'complete'])->name('practice.sessions.complete');

    Route::get('review', [ReviewController::class, 'index'])->name('review.index');
    Route::get('review/session', [ReviewController::class, 'session'])->name('review.session');
    Route::post('review/rate', [ReviewController::class, 'rate'])->name('review.rate');

    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    Route::get('achievements', [AchievementController::class, 'index'])->name('achievements.index');

    Route::get('study/today', [DailyStudyController::class, 'show'])->name('study.today');
    Route::post('study/today/step', [DailyStudyController::class, 'advance'])->name('study.today.step');

    Route::get('settings/learning', [LearningSettingsController::class, 'edit'])->name('settings.learning.edit');
    Route::put('settings/learning', [LearningSettingsController::class, 'update'])->name('settings.learning.update');
    Route::get('settings/export', [ExportImportController::class, 'export'])->name('settings.export');
    Route::post('settings/import', [ExportImportController::class, 'import'])->name('settings.import');
});

require __DIR__.'/settings.php';
