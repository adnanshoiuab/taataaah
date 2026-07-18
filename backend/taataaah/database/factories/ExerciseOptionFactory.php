<?php

namespace Database\Factories;

use App\Models\ExerciseOption;
use App\Models\Exercise;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExerciseOptionFactory extends Factory
{
    protected $model = ExerciseOption::class;

    public function definition(): array
    {
        return [
            'exercise_id' => Exercise::factory(),
            'text' => fake()->word(),
            'image_url' => null,
            'is_correct' => false,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
