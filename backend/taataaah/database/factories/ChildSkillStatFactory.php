<?php

namespace Database\Factories;

use App\Models\ChildSkillStat;
use App\Models\Child;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChildSkillStatFactory extends Factory
{
    protected $model = ChildSkillStat::class;

    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'skill_type' => fake()->randomElement(['reading', 'writing', 'listening', 'phonetic_awareness']),
            'score' => fake()->numberBetween(0, 100),
            'attempts_count' => fake()->numberBetween(0, 500),
            'correct_count' => fake()->numberBetween(0, 500),
            'last_practiced_at' => fake()->optional(0.8)->dateTimeBetween('-7 days', 'now'),
        ];
    }
}
