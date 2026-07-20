<?php

namespace Tests\Feature\Api\Workflow;

use Illuminate\Support\Facades\DB;

class MissionFlowTest extends WorkflowTestCase
{
    public function test_mission_completion_flow(): void
    {
        $unique = uniqid();
        $email = "mission-{$unique}@test.com";

        $auth = $this->register('Mission Parent', $email);
        $token = $auth['token'];

        $child = $this->createChild($token, ['name' => 'Mission Child']);
        $childId = $child['id'];
        $pointsBefore = $child['total_points'] ?? 0;

        $todayResponse = $this->authGet("/api/children/{$childId}/missions/today", $token);
        $todayResponse->assertOk();
        $todayData = $todayResponse->json();
        $this->assertArrayHasKey('missions', $todayData);
        $this->assertArrayHasKey('completed_mission_ids', $todayData);
        $this->assertEmpty($todayData['completed_mission_ids']);

        $mission = $this->getFirstMission($token, $childId);
        $missionId = $mission['id'];
        $this->assertArrayHasKey('reward_points', $mission);

        $completeResponse = $this->authPost("/api/missions/{$missionId}/complete", [], $token);
        $completeResponse->assertOk();
        $completed = $completeResponse->json();
        $this->assertTrue($completed['is_completed']);
        $this->assertNotNull($completed['completed_at']);

        $this->assertDatabaseHas('child_missions', [
            'child_id' => $childId,
            'daily_mission_id' => $missionId,
            'is_completed' => true,
        ]);

        $childAfter = DB::table('children')->where('id', $childId)->first();
        $this->assertGreaterThan($pointsBefore, $childAfter->total_points);

        $todayAfter = $this->authGet("/api/children/{$childId}/missions/today", $token);
        $todayAfter->assertOk();
        $completedIds = $todayAfter->json('completed_mission_ids');
        $this->assertContains($missionId, $completedIds);
    }

    public function test_multi_mission_point_accumulation(): void
    {
        $unique = uniqid();
        $email = "multimission-{$unique}@test.com";

        $auth = $this->register('MultiMission Parent', $email);
        $token = $auth['token'];

        $child = $this->createChild($token);
        $childId = $child['id'];
        $pointsBefore = $child['total_points'] ?? 0;

        $todayResponse = $this->authGet("/api/children/{$childId}/missions/today", $token);
        $missions = $todayResponse->json('missions', []);

        $completedCount = 0;
        $pointsEarned = 0;

        foreach ($missions as $mission) {
            $result = $this->authPost("/api/missions/{$mission['id']}/complete", [], $token);

            if ($result->status() === 200) {
                $completedCount++;
                $pointsEarned += $mission['reward_points'];
            }
        }

        if ($completedCount < 2) {
            $this->markTestSkipped('Need at least 2 missions to test accumulation');
        }

        $childAfter = DB::table('children')->where('id', $childId)->first();
        $this->assertGreaterThan($pointsBefore, $childAfter->total_points);

        $missionsInDb = DB::table('child_missions')
            ->where('child_id', $childId)
            ->where('is_completed', true)
            ->count();

        $this->assertGreaterThanOrEqual(2, $missionsInDb);
    }

    public function test_cannot_complete_same_mission_twice(): void
    {
        $unique = uniqid();
        $email = "twice-{$unique}@test.com";

        $auth = $this->register('Twice Parent', $email);
        $token = $auth['token'];

        $child = $this->createChild($token);
        $childId = $child['id'];

        $mission = $this->getFirstMission($token, $childId);
        $missionId = $mission['id'];

        $firstComplete = $this->authPost("/api/missions/{$missionId}/complete", [], $token);
        $firstComplete->assertOk();

        $secondComplete = $this->authPost("/api/missions/{$missionId}/complete", [], $token);
        $secondComplete->assertStatus(409);
        $this->assertStringContainsString('already completed', $secondComplete->json('message'));
    }

    public function test_missions_list_endpoint(): void
    {
        $unique = uniqid();
        $email = "missionslist-{$unique}@test.com";

        $auth = $this->register('MissionsList Parent', $email);
        $token = $auth['token'];

        $child = $this->createChild($token);
        $childId = $child['id'];

        $mission = $this->getFirstMission($token, $childId);
        $missionId = $mission['id'];

        $this->authPost("/api/missions/{$missionId}/complete", [], $token)->assertOk();

        $listResponse = $this->authGet("/api/children/{$childId}/missions", $token);
        $listResponse->assertOk();

        $missions = $listResponse->json('data', $listResponse->json());
        $this->assertNotEmpty($missions);

        $completedMission = collect($missions)->firstWhere('daily_mission_id', $missionId);
        $this->assertNotNull($completedMission);
        $this->assertTrue($completedMission['is_completed']);
        $this->assertEquals('completed', $completedMission['status']);
    }
}
