<?php

namespace Database\Factories;

use App\Models\ExerciseCategory;
use App\Models\LearningModule;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExerciseCategoryFactory extends Factory
{
    protected $model = ExerciseCategory::class;

    public function definition(): array
    {
        return [
            'learning_module_id' => LearningModule::factory(),
            'name' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
            'sort_order' => fake()->numberBetween(1, 20),
            'is_active' => true,
        ];
    }
}
