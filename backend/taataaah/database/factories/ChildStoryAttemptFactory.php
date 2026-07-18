<?php

namespace Database\Factories;

use App\Models\ChildStoryAttempt;
use App\Models\Child;
use App\Models\ChildSession;
use App\Models\Story;
use App\Models\StoryQuestion;
use App\Models\StoryAnswer;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChildStoryAttemptFactory extends Factory
{
    protected $model = ChildStoryAttempt::class;

    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'child_session_id' => ChildSession::factory(),
            'story_id' => Story::factory(),
            'story_question_id' => StoryQuestion::factory(),
            'story_answer_id' => StoryAnswer::factory(),
            'is_correct' => fake()->boolean(70),
            'time_taken_seconds' => fake()->optional(0.8)->numberBetween(3, 120),
            'attempt_number' => 1,
        ];
    }
}
