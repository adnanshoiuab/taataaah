<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('content');
            $table->string('image_url')->nullable();
            $table->string('audio_url')->nullable();
            $table->enum('difficulty', ['easy', 'medium', 'hard']);
            $table->unsignedSmallInteger('reading_level')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index('difficulty');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};
