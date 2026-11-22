<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('activity_date');
            $table->unsignedSmallInteger('words_added')->default(0);
            $table->unsignedSmallInteger('reviews_completed')->default(0);
            $table->unsignedSmallInteger('quizzes_completed')->default(0);
            $table->unsignedSmallInteger('practice_minutes')->default(0);
            $table->unsignedInteger('xp_earned')->default(0);
            $table->boolean('goal_met')->default(false);
            $table->timestamps();

            $table->unique(['user_id', 'activity_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_activities');
    }
};
