<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vocabulary_words', function (Blueprint $table) {
            $table->id();
            $table->foreignId('letter_id')->constrained()->cascadeOnDelete();
            $table->string('word');
            $table->string('translation');
            $table->string('image_url')->nullable();
            $table->string('audio_url')->nullable();
            $table->enum('difficulty', ['easy', 'medium', 'hard']);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index('letter_id');
            $table->index('difficulty');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vocabulary_words');
    }
};
