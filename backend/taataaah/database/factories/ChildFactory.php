<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\User;
use App\Models\Avatar;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChildFactory extends Factory
{
    protected $model = Child::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->firstName(),
            'date_of_birth' => fake()->dateTimeBetween('-10 years', '-3 years'),
            'gender' => fake()->randomElement(['male', 'female']),
            'avatar_id' => Avatar::factory(),
            'level' => 1,
            'total_points' => 0,
            'current_streak' => 0,
            'best_streak' => 0,
        ];
    }
}
