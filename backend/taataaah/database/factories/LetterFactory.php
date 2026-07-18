<?php

namespace Database\Factories;

use App\Models\Letter;
use Illuminate\Database\Eloquent\Factories\Factory;

class LetterFactory extends Factory
{
    protected $model = Letter::class;

    public function definition(): array
    {
        $character = fake()->unique()->randomLetter();

        return [
            'character' => $character,
            'name' => 'Letter ' . $character,
            'transliteration' => strtolower($character),
            'audio_url' => '/audio/letters/' . strtolower($character) . '.mp3',
            'image_url' => '/images/letters/' . strtolower($character) . '.png',
            'sort_order' => fake()->unique()->numberBetween(1, 30),
            'is_active' => true,
        ];
    }
}
