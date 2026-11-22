<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_learning_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('daily_word_goal')->default(5);
            $table->unsignedSmallInteger('daily_review_goal')->default(20);
            $table->unsignedSmallInteger('max_new_words_per_day')->default(10);
            $table->unsignedInteger('xp')->default(0);
            $table->unsignedInteger('streak_current')->default(0);
            $table->unsignedInteger('streak_best')->default(0);
            $table->date('last_activity_date')->nullable();
            $table->json('srs_intervals')->nullable();
            $table->json('preferred_quiz_types')->nullable();
            $table->string('review_direction')->default('word_to_meaning');
            $table->boolean('browser_notifications')->default(false);
            $table->boolean('focus_timer_enabled')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_learning_profiles');
    }
};
