<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child_exercise_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('child_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_option_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_correct');
            $table->unsignedSmallInteger('time_taken_seconds')->nullable();
            $table->unsignedSmallInteger('attempt_number')->default(1);
            $table->timestamps();

            $table->index('child_id');
            $table->index('child_session_id');
            $table->index('exercise_id');
            $table->index(['child_id', 'exercise_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_exercise_attempts');
    }
};
