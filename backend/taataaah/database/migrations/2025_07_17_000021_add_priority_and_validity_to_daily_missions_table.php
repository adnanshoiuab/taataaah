<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daily_missions', function (Blueprint $table) {
            $table->unsignedTinyInteger('priority')->default(0)->after('reward_points');
            $table->date('valid_from')->nullable()->after('priority');
            $table->date('valid_until')->nullable()->after('valid_from');
        });
    }

    public function down(): void
    {
        Schema::table('daily_missions', function (Blueprint $table) {
            $table->dropColumn(['priority', 'valid_from', 'valid_until']);
        });
    }
};
