<?php

namespace Database\Factories;

use App\Models\LetterGroupItem;
use App\Models\LetterGroup;
use App\Models\Letter;
use Illuminate\Database\Eloquent\Factories\Factory;

class LetterGroupItemFactory extends Factory
{
    protected $model = LetterGroupItem::class;

    public function definition(): array
    {
        return [
            'letter_group_id' => LetterGroup::factory(),
            'letter_id' => Letter::factory(),
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}
