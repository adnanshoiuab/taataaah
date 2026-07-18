<?php

namespace Database\Seeders;

use App\Models\Avatar;
use Illuminate\Database\Seeder;

class AvatarSeeder extends Seeder
{
    public function run(): void
    {
        $avatars = [
            ['name' => 'Happy Lion', 'image_url' => '/images/avatars/happy-lion.png', 'sort_order' => 1],
            ['name' => 'Clever Fox', 'image_url' => '/images/avatars/clever-fox.png', 'sort_order' => 2],
            ['name' => 'Friendly Owl', 'image_url' => '/images/avatars/friendly-owl.png', 'sort_order' => 3],
            ['name' => 'Playful Bunny', 'image_url' => '/images/avatars/playful-bunny.png', 'sort_order' => 4],
            ['name' => 'Brave Bear', 'image_url' => '/images/avatars/brave-bear.png', 'sort_order' => 5],
            ['name' => 'Wise Turtle', 'image_url' => '/images/avatars/wise-turtle.png', 'sort_order' => 6],
            ['name' => 'Cheerful Dolphin', 'image_url' => '/images/avatars/cheerful-dolphin.png', 'sort_order' => 7],
            ['name' => 'Curious Cat', 'image_url' => '/images/avatars/curious-cat.png', 'sort_order' => 8],
        ];

        foreach ($avatars as $avatar) {
            Avatar::create($avatar);
        }
    }
}
