<?php

namespace Database\Seeders;

use App\Models\VocabularyWord;
use App\Models\Letter;
use Illuminate\Database\Seeder;

class VocabularyWordSeeder extends Seeder
{
    public function run(): void
    {
        $words = [
            ['letter' => 'A', 'word' => 'Apple', 'translation' => 'A round fruit', 'difficulty' => 'easy'],
            ['letter' => 'B', 'word' => 'Ball', 'translation' => 'A round toy', 'difficulty' => 'easy'],
            ['letter' => 'C', 'word' => 'Cat', 'translation' => 'A small animal', 'difficulty' => 'easy'],
            ['letter' => 'D', 'word' => 'Dog', 'translation' => 'A loyal pet', 'difficulty' => 'easy'],
            ['letter' => 'E', 'word' => 'Elephant', 'translation' => 'A large animal', 'difficulty' => 'medium'],
        ];

        foreach ($words as $wordData) {
            $letter = Letter::where('character', $wordData['letter'])->first();
            if ($letter) {
                VocabularyWord::create([
                    'letter_id' => $letter->id,
                    'word' => $wordData['word'],
                    'translation' => $wordData['translation'],
                    'difficulty' => $wordData['difficulty'],
                    'sort_order' => 1,
                ]);
            }
        }
    }
}
