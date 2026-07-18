<?php

namespace Database\Factories;

use App\Models\ChildMission;
use App\Models\Child;
use App\Models\DailyMission;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChildMissionFactory extends Factory
{
    protected $model = ChildMission::class;

    public function definition(): array
    {
        $isCompleted = fake()->boolean(30);

        return [
            'child_id' => Child::factory(),
            'daily_mission_id' => DailyMission::factory(),
            'progress' => $isCompleted ? fake()->numberBetween(3, 10) : fake()->numberBetween(0, 2),
            'is_completed' => $isCompleted,
            'completed_at' => $isCompleted ? fake()->dateTimeBetween('-7 days', 'now') : null,
            'reward_claimed' => $isCompleted ? fake()->boolean(50) : false,
        ];
    }
}
