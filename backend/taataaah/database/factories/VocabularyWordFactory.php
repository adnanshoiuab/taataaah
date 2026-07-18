<?php

namespace Database\Factories;

use App\Models\VocabularyWord;
use App\Models\Letter;
use Illuminate\Database\Eloquent\Factories\Factory;

class VocabularyWordFactory extends Factory
{
    protected $model = VocabularyWord::class;

    public function definition(): array
    {
        return [
            'letter_id' => Letter::factory(),
            'word' => fake()->unique()->word(),
            'translation' => fake()->word(),
            'image_url' => null,
            'audio_url' => null,
            'difficulty' => fake()->randomElement(['easy', 'medium', 'hard']),
            'sort_order' => fake()->numberBetween(1, 50),
            'is_active' => true,
        ];
    }
}
