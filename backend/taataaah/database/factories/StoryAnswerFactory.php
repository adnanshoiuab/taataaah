<?php

namespace Database\Factories;

use App\Models\StoryAnswer;
use App\Models\StoryQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

class StoryAnswerFactory extends Factory
{
    protected $model = StoryAnswer::class;

    public function definition(): array
    {
        return [
            'story_question_id' => StoryQuestion::factory(),
            'text' => fake()->word(),
            'is_correct' => false,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
