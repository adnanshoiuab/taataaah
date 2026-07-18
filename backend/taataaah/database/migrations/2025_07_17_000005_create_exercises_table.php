<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exercise_category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('instruction')->nullable();
            $table->enum('type', ['multiple_choice', 'true_false', 'matching', 'fill_blank', 'ordering']);
            $table->enum('difficulty', ['easy', 'medium', 'hard']);
            $table->json('content')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index('exercise_category_id');
            $table->index(['exercise_category_id', 'difficulty']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
