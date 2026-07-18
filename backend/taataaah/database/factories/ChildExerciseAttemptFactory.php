<?php

namespace Database\Factories;

use App\Models\ChildExerciseAttempt;
use App\Models\Child;
use App\Models\ChildSession;
use App\Models\Exercise;
use App\Models\ExerciseOption;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChildExerciseAttemptFactory extends Factory
{
    protected $model = ChildExerciseAttempt::class;

    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'child_session_id' => ChildSession::factory(),
            'exercise_id' => Exercise::factory(),
            'exercise_option_id' => ExerciseOption::factory(),
            'is_correct' => fake()->boolean(70),
            'time_taken_seconds' => fake()->optional(0.8)->numberBetween(3, 120),
            'attempt_number' => 1,
        ];
    }
}
