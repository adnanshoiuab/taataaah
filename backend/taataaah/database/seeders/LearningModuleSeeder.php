<?php

namespace Database\Seeders;

use App\Models\LearningModule;
use App\Models\ExerciseCategory;
use App\Models\Exercise;
use App\Models\ExerciseOption;
use Illuminate\Database\Seeder;

class LearningModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            [
                'name' => 'Letters',
                'description' => 'Learn the alphabet through interactive exercises',
                'icon' => 'pencil',
                'sort_order' => 1,
                'categories' => [
                    ['name' => 'Letter Recognition', 'description' => 'Identify letters by shape and sound'],
                    ['name' => 'Letter Tracing', 'description' => 'Practice writing each letter'],
                ],
            ],
            [
                'name' => 'Vocabulary',
                'description' => 'Build your word bank with new vocabulary',
                'icon' => 'book',
                'sort_order' => 2,
                'categories' => [
                    ['name' => 'Word Meanings', 'description' => 'Learn what words mean'],
                    ['name' => 'Word Spelling', 'description' => 'Practice spelling words correctly'],
                ],
            ],
            [
                'name' => 'Stories',
                'description' => 'Read fun stories and answer questions',
                'icon' => 'star',
                'sort_order' => 3,
                'categories' => [
                    ['name' => 'Reading Comprehension', 'description' => 'Understand what you read'],
                    ['name' => 'Story Sequencing', 'description' => 'Put story events in order'],
                ],
            ],
        ];

        foreach ($modules as $moduleData) {
            $categories = $moduleData['categories'];
            unset($moduleData['categories']);

            $module = LearningModule::create($moduleData);

            foreach ($categories as $categoryData) {
                $category = $module->exerciseCategories()->create($categoryData);

                $exercise = $category->exercises()->create([
                    'title' => $categoryData['name'] . ' - Practice',
                    'instruction' => 'Complete this exercise',
                    'type' => 'multiple_choice',
                    'difficulty' => 'easy',
                    'sort_order' => 1,
                ]);

                $options = ['Option A', 'Option B', 'Option C', 'Option D'];
                foreach ($options as $index => $optionText) {
                    $exercise->options()->create([
                        'text' => $optionText,
                        'is_correct' => $index === 0,
                        'sort_order' => $index + 1,
                    ]);
                }
            }
        }
    }
}
