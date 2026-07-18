<?php

namespace Database\Factories;

use App\Models\Exercise;
use App\Models\ExerciseCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExerciseFactory extends Factory
{
    protected $model = Exercise::class;

    public function definition(): array
    {
        return [
            'exercise_category_id' => ExerciseCategory::factory(),
            'title' => fake()->sentence(3),
            'instruction' => fake()->sentence(),
            'type' => fake()->randomElement(['multiple_choice', 'true_false', 'matching', 'fill_blank', 'ordering']),
            'difficulty' => fake()->randomElement(['easy', 'medium', 'hard']),
            'content' => null,
            'sort_order' => fake()->numberBetween(1, 50),
            'is_active' => true,
        ];
    }
}
