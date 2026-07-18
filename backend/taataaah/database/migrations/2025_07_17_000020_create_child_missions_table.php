<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child_missions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('daily_mission_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('progress')->default(0);
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->boolean('reward_claimed')->default(false);
            $table->timestamps();

            $table->unique(['child_id', 'daily_mission_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_missions');
    }
};
