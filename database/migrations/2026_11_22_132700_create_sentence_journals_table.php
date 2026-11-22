<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sentence_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('word_id')->constrained()->cascadeOnDelete();
            $table->text('sentence');
            $table->boolean('used_correctly')->default(true);
            $table->date('journal_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sentence_journals');
    }
};
