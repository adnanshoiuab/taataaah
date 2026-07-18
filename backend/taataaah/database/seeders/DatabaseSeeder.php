<?php

namespace Database\Seeders;

use App\Enums\SkillType;
use App\Models\Avatar;
use App\Models\ChildSkillStat;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            AvatarSeeder::class,
            LearningModuleSeeder::class,
            LetterSeeder::class,
            VocabularyWordSeeder::class,
            StorySeeder::class,
            DailyMissionSeeder::class,
        ]);

        $user = User::factory()->create([
            'name' => 'Test Parent',
            'email' => 'parent@test.com',
        ]);

        $avatars = Avatar::all();

        for ($i = 0; $i < 2; $i++) {
            $child = $user->children()->create([
                'name' => fake()->firstName(),
                'date_of_birth' => fake()->dateTimeBetween('-8 years', '-3 years'),
                'gender' => fake()->randomElement(['male', 'female']),
                'avatar_id' => $avatars->random()->id,
                'level' => fake()->numberBetween(1, 5),
                'total_points' => fake()->numberBetween(0, 500),
                'current_streak' => fake()->numberBetween(0, 10),
                'best_streak' => fake()->numberBetween(0, 20),
            ]);

            $skills = [
                SkillType::Reading,
                SkillType::Writing,
                SkillType::Listening,
                SkillType::PhoneticAwareness,
            ];

            foreach ($skills as $skill) {
                ChildSkillStat::create([
                    'child_id' => $child->id,
                    'skill_type' => $skill,
                    'score' => fake()->numberBetween(10, 100),
                    'attempts_count' => fake()->numberBetween(5, 50),
                    'correct_count' => fake()->numberBetween(2, 40),
                    'last_practiced_at' => fake()->optional(0.8)->dateTimeBetween('-7 days', 'now'),
                ]);
            }
        }
    }
}
