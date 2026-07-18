<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DailyMissionTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(): User
    {
        return User::create([
            'name' => 'Test Parent',
            'email' => 'parent@test.com',
            'password' => Hash::make('password123'),
        ]);
    }

    private function createChild(int $userId): int
    {
        return DB::table('children')->insertGetId([
            'user_id' => $userId,
            'name' => 'Test Child',
            'date_of_birth' => Carbon::now()->subYears(5)->toDateString(),
            'gender' => 'male',
            'level' => 1,
            'total_points' => 0,
            'current_streak' => 0,
            'best_streak' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createDailyMission(array $overrides = []): int
    {
        return DB::table('daily_missions')->insertGetId(array_merge([
            'title' => 'Complete 3 Exercises',
            'description' => 'Finish 3 exercises today',
            'mission_type' => 'exercise',
            'target_count' => 3,
            'reward_points' => 50,
            'priority' => 1,
            'is_active' => true,
            'valid_from' => Carbon::today()->subDays(7)->toDateString(),
            'valid_until' => Carbon::today()->addDays(7)->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));
    }

    private function createChildMission(int $childId, int $missionId, array $overrides = []): int
    {
        return DB::table('child_missions')->insertGetId(array_merge([
            'child_id' => $childId,
            'daily_mission_id' => $missionId,
            'progress' => 0,
            'is_completed' => false,
            'reward_claimed' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));
    }

    public function test_can_list_child_missions(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $missionId = $this->createDailyMission();
        $this->createChildMission($childId, $missionId);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson("/api/children/{$childId}/missions");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.daily_mission_id', $missionId)
            ->assertJsonPath('data.0.is_completed', false);
    }

    public function test_can_get_todays_missions(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);

        $this->createDailyMission([
            'title' => 'Active Mission',
            'valid_from' => Carbon::today()->subDays(3)->toDateString(),
            'valid_until' => Carbon::today()->addDays(3)->toDateString(),
        ]);

        $this->createDailyMission([
            'title' => 'Open-ended Mission',
            'valid_from' => Carbon::today()->subDays(3)->toDateString(),
            'valid_until' => null,
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson("/api/children/{$childId}/missions/today");

        $response->assertStatus(200)
            ->assertJsonCount(2, 'missions')
            ->assertJsonFragment(['title' => 'Active Mission'])
            ->assertJsonFragment(['title' => 'Open-ended Mission']);
    }

    public function test_todays_missions_excludes_expired(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);

        $this->createDailyMission([
            'title' => 'Expired Mission',
            'valid_from' => Carbon::today()->subDays(10)->toDateString(),
            'valid_until' => Carbon::yesterday()->toDateString(),
        ]);

        $this->createDailyMission([
            'title' => 'Valid Mission',
            'valid_from' => Carbon::today()->subDays(3)->toDateString(),
            'valid_until' => Carbon::today()->addDays(3)->toDateString(),
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson("/api/children/{$childId}/missions/today");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'missions')
            ->assertJsonFragment(['title' => 'Valid Mission'])
            ->assertJsonMissing(['title' => 'Expired Mission']);
    }

    public function test_can_complete_mission(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $missionId = $this->createDailyMission(['reward_points' => 50]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/missions/{$missionId}/complete");

        $response->assertStatus(200)
            ->assertJsonFragment(['is_completed' => true])
            ->assertJsonFragment(['reward_claimed' => true]);

        $childData = DB::table('children')->where('id', $childId)->first();
        $this->assertEquals(50, $childData->total_points);

        $childMission = DB::table('child_missions')
            ->where('child_id', $childId)
            ->where('daily_mission_id', $missionId)
            ->first();
        $this->assertNotNull($childMission->completed_at);
    }

    public function test_cannot_complete_already_completed_mission(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $missionId = $this->createDailyMission();

        $this->createChildMission($childId, $missionId, [
            'is_completed' => true,
            'reward_claimed' => true,
            'progress' => 3,
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/missions/{$missionId}/complete");

        $response->assertStatus(409)
            ->assertJsonFragment(['message' => 'Mission already completed']);
    }

    public function test_unauthenticated_user_cannot_complete_mission(): void
    {
        $response = $this->postJson('/api/missions/1/complete');

        $response->assertStatus(401);
    }

    public function test_mission_response_structure(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);

        $missionId = $this->createDailyMission([
            'title' => 'Read a Story',
            'description' => 'Read one story today',
            'mission_type' => 'story',
        ]);

        $this->createChildMission($childId, $missionId);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson("/api/children/{$childId}/missions");

        $response->assertStatus(200)
            ->assertJsonPath('data.0.mission_title', 'Read a Story')
            ->assertJsonPath('data.0.mission_description', 'Read one story today')
            ->assertJsonPath('data.0.mission_type', 'story')
            ->assertJsonPath('data.0.status', 'in_progress')
            ->assertJsonStructure([
                'data' => [
                    [
                        'id',
                        'daily_mission_id',
                        'mission_title',
                        'mission_description',
                        'mission_type',
                        'progress',
                        'is_completed',
                        'status',
                        'reward_claimed',
                        'created_at',
                    ],
                ],
            ]);
    }
}
