<?php

namespace Database\Factories;

use App\Models\LetterGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

class LetterGroupFactory extends Factory
{
    protected $model = LetterGroup::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
            'sort_order' => fake()->numberBetween(1, 20),
            'is_active' => true,
        ];
    }
}
