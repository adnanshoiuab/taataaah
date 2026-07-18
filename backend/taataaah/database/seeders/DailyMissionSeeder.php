<?php

namespace Database\Seeders;

use App\Models\DailyMission;
use Illuminate\Database\Seeder;

class DailyMissionSeeder extends Seeder
{
    public function run(): void
    {
        $missions = [
            [
                'title' => 'Practice Letters',
                'description' => 'Complete 3 letter exercises today',
                'mission_type' => 'exercise',
                'target_count' => 3,
                'reward_points' => 10,
                'priority' => 1,
                'valid_from' => now()->subDay(),
                'valid_until' => now()->addDays(30),
            ],
            [
                'title' => 'Read a Story',
                'description' => 'Read and answer questions for 1 story',
                'mission_type' => 'story',
                'target_count' => 1,
                'reward_points' => 15,
                'priority' => 2,
                'valid_from' => now()->subDay(),
                'valid_until' => now()->addDays(30),
            ],
            [
                'title' => 'Learn New Words',
                'description' => 'Learn 5 new vocabulary words',
                'mission_type' => 'vocabulary',
                'target_count' => 5,
                'reward_points' => 20,
                'priority' => 3,
                'valid_from' => now()->subDay(),
                'valid_until' => now()->addDays(30),
            ],
            [
                'title' => 'Master a Letter',
                'description' => 'Practice writing one letter perfectly',
                'mission_type' => 'letter',
                'target_count' => 1,
                'reward_points' => 25,
                'priority' => 4,
                'valid_from' => now()->subDay(),
                'valid_until' => now()->addDays(30),
            ],
        ];

        foreach ($missions as $missionData) {
            DailyMission::create($missionData);
        }
    }
}
