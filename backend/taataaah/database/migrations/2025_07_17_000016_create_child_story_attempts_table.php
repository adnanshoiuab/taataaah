<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child_story_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('child_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('story_id')->constrained()->cascadeOnDelete();
            $table->foreignId('story_question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('story_answer_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_correct');
            $table->unsignedSmallInteger('time_taken_seconds')->nullable();
            $table->unsignedSmallInteger('attempt_number')->default(1);
            $table->timestamps();

            $table->index('child_id');
            $table->index('child_session_id');
            $table->index('story_id');
            $table->index('story_question_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_story_attempts');
    }
};
