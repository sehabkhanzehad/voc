<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('words', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('confusable_group_id')->nullable()->constrained()->nullOnDelete();
            $table->string('word');
            $table->string('word_normalized');
            $table->text('meaning');
            $table->string('part_of_speech')->default('noun');
            $table->json('examples')->nullable();
            $table->text('collocations')->nullable();
            $table->text('personal_note')->nullable();
            $table->text('mnemonic')->nullable();
            $table->json('synonyms')->nullable();
            $table->json('antonyms')->nullable();
            $table->string('pronunciation_url')->nullable();
            $table->unsignedTinyInteger('difficulty')->default(3);
            $table->boolean('is_favorite')->default(false);
            $table->string('learning_status')->default('new');
            $table->unsignedTinyInteger('srs_stage')->default(0);
            $table->timestamp('next_review_at')->nullable();
            $table->string('ease_bucket')->default('medium');
            $table->unsignedSmallInteger('lapse_count')->default(0);
            $table->unsignedSmallInteger('correct_streak')->default(0);
            $table->boolean('is_leech')->default(false);
            $table->timestamps();

            $table->unique(['user_id', 'word_normalized']);
            $table->index(['user_id', 'next_review_at']);
            $table->index(['user_id', 'learning_status']);
            $table->index(['user_id', 'is_leech']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('words');
    }
};
