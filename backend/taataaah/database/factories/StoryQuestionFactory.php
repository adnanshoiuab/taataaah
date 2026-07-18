<?php

namespace Database\Factories;

use App\Models\StoryQuestion;
use App\Models\Story;
use Illuminate\Database\Eloquent\Factories\Factory;

class StoryQuestionFactory extends Factory
{
    protected $model = StoryQuestion::class;

    public function definition(): array
    {
        return [
            'story_id' => Story::factory(),
            'question' => fake()->sentence() . '?',
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}
