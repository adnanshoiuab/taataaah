<?php

namespace Database\Factories;

use App\Models\Avatar;
use Illuminate\Database\Eloquent\Factories\Factory;

class AvatarFactory extends Factory
{
    protected $model = Avatar::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'image_url' => '/images/avatars/' . fake()->uuid() . '.png',
            'sort_order' => fake()->unique()->numberBetween(1, 100),
            'is_active' => true,
        ];
    }
}
