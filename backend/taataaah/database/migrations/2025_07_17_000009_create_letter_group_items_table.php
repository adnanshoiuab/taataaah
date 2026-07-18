<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letter_group_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('letter_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('letter_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['letter_group_id', 'letter_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_group_items');
    }
};
