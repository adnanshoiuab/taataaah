<?php

namespace Database\Factories;

use App\Models\DailyMission;
use App\Models\LearningModule;
use Illuminate\Database\Eloquent\Factories\Factory;

class DailyMissionFactory extends Factory
{
    protected $model = DailyMission::class;

    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'description' => fake()->sentence(),
            'mission_type' => fake()->randomElement(['exercise', 'story', 'vocabulary', 'letter']),
            'related_module_id' => LearningModule::factory(),
            'target_count' => fake()->numberBetween(1, 10),
            'reward_points' => fake()->numberBetween(5, 50),
            'is_active' => true,
        ];
    }
}
