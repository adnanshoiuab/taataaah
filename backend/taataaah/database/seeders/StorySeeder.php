<?php

namespace Database\Seeders;

use App\Models\Story;
use App\Models\StoryQuestion;
use App\Models\StoryAnswer;
use Illuminate\Database\Seeder;

class StorySeeder extends Seeder
{
    public function run(): void
    {
        $story = Story::create([
            'title' => 'The Little Bird',
            'content' => 'Once upon a time, there was a little bird who lived in a big tree. Every morning, the bird would sing a beautiful song. One day, a friend joined the bird, and they sang together.',
            'difficulty' => 'easy',
            'reading_level' => 1,
            'sort_order' => 1,
        ]);

        $question = $story->questions()->create([
            'question' => 'Where did the little bird live?',
            'sort_order' => 1,
        ]);

        $question->answers()->create(['text' => 'In a big tree', 'is_correct' => true, 'sort_order' => 1]);
        $question->answers()->create(['text' => 'In a small house', 'is_correct' => false, 'sort_order' => 2]);
        $question->answers()->create(['text' => 'On the ground', 'is_correct' => false, 'sort_order' => 3]);

        $question2 = $story->questions()->create([
            'question' => 'What did the bird do every morning?',
            'sort_order' => 2,
        ]);

        $question2->answers()->create(['text' => 'Sang a beautiful song', 'is_correct' => true, 'sort_order' => 1]);
        $question2->answers()->create(['text' => 'Ate breakfast', 'is_correct' => false, 'sort_order' => 2]);
        $question2->answers()->create(['text' => 'Flew away', 'is_correct' => false, 'sort_order' => 3]);
    }
}
