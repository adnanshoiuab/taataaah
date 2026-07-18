<?php

namespace Database\Factories;

use App\Models\LearningModule;
use Illuminate\Database\Eloquent\Factories\Factory;

class LearningModuleFactory extends Factory
{
    protected $model = LearningModule::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
            'icon' => fake()->randomElement(['book', 'pencil', 'star', 'music', 'globe']),
            'sort_order' => fake()->unique()->numberBetween(1, 20),
            'is_active' => true,
        ];
    }
}
