<?php

namespace Database\Factories;

use App\Models\AiRecommendation;
use App\Models\Child;
use App\Models\LearningModule;
use Illuminate\Database\Eloquent\Factories\Factory;

class AiRecommendationFactory extends Factory
{
    protected $model = AiRecommendation::class;

    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'recommendation_type' => fake()->randomElement(['exercise', 'story', 'letter', 'vocabulary']),
            'title' => fake()->sentence(3),
            'message' => fake()->sentence(),
            'related_module_id' => LearningModule::factory(),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'is_read' => false,
        ];
    }
}
