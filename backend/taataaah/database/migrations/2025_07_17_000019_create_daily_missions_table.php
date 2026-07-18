<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_missions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('mission_type', ['exercise', 'story', 'vocabulary', 'letter']);
            $table->foreignId('related_module_id')->nullable()->nullOnDelete();
            $table->unsignedSmallInteger('target_count');
            $table->unsignedInteger('reward_points');
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_missions');
    }
};
