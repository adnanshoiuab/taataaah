<?php

namespace Tests\Feature\Api\Workflow;

class OnboardingTest extends WorkflowTestCase
{
    public function test_complete_onboarding_flow(): void
    {
        $unique = uniqid();
        $email = "onboard-{$unique}@test.com";

        $auth = $this->register('Parent User', $email);
        $token = $auth['token'];
        $this->assertNotEmpty($token);
        $this->assertArrayHasKey('id', $auth['user']);

        $loginResult = $this->login($email);
        $this->assertNotEmpty($loginResult['token']);

        $token = $loginResult['token'];

        $meResponse = $this->authGet('/api/me', $token);
        $meResponse->assertOk();
        $this->assertEquals('Parent User', $meResponse->json('user.name'));
        $this->assertEquals($email, $meResponse->json('user.email'));

        $child = $this->createChild($token, ['name' => 'Ahmed']);
        $this->assertArrayHasKey('id', $child);
        $this->assertEquals('Ahmed', $child['name']);
        $this->assertArrayHasKey('skill_stats', $child);

        $this->assertDatabaseHas('children', [
            'name' => 'Ahmed',
            'gender' => 'male',
        ]);

        $childId = $child['id'];

        $showResponse = $this->authGet("/api/children/{$childId}", $token);
        $showResponse->assertOk();
        $this->assertEquals('Ahmed', $showResponse->json('name'));

        $statsResponse = $this->authGet("/api/children/{$childId}/skill-stats", $token);
        $statsResponse->assertOk();
        $stats = $statsResponse->json();
        $this->assertGreaterThanOrEqual(1, count($stats));

        $skillTypes = array_column($stats, 'skill_type');
        $this->assertContains('reading', $skillTypes);

        foreach ($stats as $stat) {
            $this->assertEquals(0, $stat['attempts_count']);
            $this->assertEquals(0, $stat['correct_count']);
        }
    }

    public function test_register_then_logout_then_login(): void
    {
        $unique = uniqid();
        $email = "flow-{$unique}@test.com";
        $password = 'securepass123';

        $auth = $this->register('Flow User', $email, $password);
        $token = $auth['token'];

        $logoutResponse = $this->authPost('/api/logout', [], $token);
        $logoutResponse->assertOk();

        $loginResult = $this->login($email, $password);
        $this->assertNotEmpty($loginResult['token']);
        $this->assertNotEquals($token, $loginResult['token']);

        $meResponse = $this->authGet('/api/me', $loginResult['token']);
        $meResponse->assertOk();
        $this->assertEquals('Flow User', $meResponse->json('user.name'));
    }

    public function test_me_returns_children_list(): void
    {
        $unique = uniqid();
        $email = "me-{$unique}@test.com";

        $auth = $this->register('Me User', $email);
        $token = $auth['token'];

        $this->createChild($token, ['name' => 'Child One']);
        $this->createChild($token, ['name' => 'Child Two']);

        $meResponse = $this->authGet('/api/me', $token);
        $meResponse->assertOk();

        $children = $meResponse->json('user.children');
        $this->assertCount(2, $children);

        $names = array_column($children, 'name');
        $this->assertContains('Child One', $names);
        $this->assertContains('Child Two', $names);
    }
}