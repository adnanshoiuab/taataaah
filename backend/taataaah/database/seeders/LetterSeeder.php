<?php

namespace Database\Seeders;

use App\Models\Letter;
use App\Models\LetterGroup;
use Illuminate\Database\Seeder;

class LetterSeeder extends Seeder
{
    public function run(): void
    {
        $letters = [
            ['character' => 'A', 'name' => 'A', 'transliteration' => 'a', 'sort_order' => 1],
            ['character' => 'B', 'name' => 'B', 'transliteration' => 'b', 'sort_order' => 2],
            ['character' => 'C', 'name' => 'C', 'transliteration' => 'c', 'sort_order' => 3],
            ['character' => 'D', 'name' => 'D', 'transliteration' => 'd', 'sort_order' => 4],
            ['character' => 'E', 'name' => 'E', 'transliteration' => 'e', 'sort_order' => 5],
        ];

        foreach ($letters as $letterData) {
            $letterData['audio_url'] = '/audio/letters/' . strtolower($letterData['character']) . '.mp3';
            $letterData['image_url'] = '/images/letters/' . strtolower($letterData['character']) . '.png';
            Letter::create($letterData);
        }

        $vowels = LetterGroup::create(['name' => 'Vowels', 'description' => 'Vowel letters', 'sort_order' => 1]);
        $consonants = LetterGroup::create(['name' => 'Consonants', 'description' => 'Consonant letters', 'sort_order' => 2]);

        $a = Letter::where('character', 'A')->first();
        $e = Letter::where('character', 'E')->first();
        $b = Letter::where('character', 'B')->first();
        $c = Letter::where('character', 'C')->first();
        $d = Letter::where('character', 'D')->first();

        if ($a) $vowels->letters()->attach($a->id, ['sort_order' => 1]);
        if ($e) $vowels->letters()->attach($e->id, ['sort_order' => 2]);
        if ($b) $consonants->letters()->attach($b->id, ['sort_order' => 1]);
        if ($c) $consonants->letters()->attach($c->id, ['sort_order' => 2]);
        if ($d) $consonants->letters()->attach($d->id, ['sort_order' => 3]);
    }
}
