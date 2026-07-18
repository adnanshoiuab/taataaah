<?php

namespace Tests\Feature\Api;

use App\Models\Avatar;
use App\Models\Child;
use App\Models\ChildSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChildSessionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    private function authHeader(): array
    {
        $token = $this->user->createToken('test-token')->plainTextToken;
        return ['Authorization' => 'Bearer ' . $token];
    }

    private function createChild(): Child
    {
        $avatar = Avatar::create([
            'name' => 'Lion',
            'image_url' => 'https://example.com/lion.png',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        return Child::create([
            'user_id' => $this->user->id,
            'name' => 'Ahmed',
            'date_of_birth' => '2018-06-15',
            'gender' => 'male',
            'avatar_id' => $avatar->id,
            'level' => 1,
        ]);
    }

    public function test_index_returns_empty_when_no_sessions(): void
    {
        $child = $this->createChild();

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/children/{$child->id}/sessions");

        $response->assertOk()
            ->assertJsonPath('data', []);
    }

    public function test_index_returns_paginated_sessions(): void
    {
        $child = $this->createChild();

        for ($i = 0; $i < 5; $i++) {
            ChildSession::create([
                'child_id' => $child->id,
                'started_at' => now()->subHours($i),
            ]);
        }

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/children/{$child->id}/sessions");

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'started_at', 'ended_at', 'duration_seconds'],
                ],
            ])
            ->assertJsonPath('data', fn (array $data) => count($data) === 5);
    }

    public function test_index_returns_sessions_ordered_by_created_at_desc(): void
    {
        $child = $this->createChild();

        $first = ChildSession::create([
            'child_id' => $child->id,
            'started_at' => now()->subDays(2),
        ]);
        $second = ChildSession::create([
            'child_id' => $child->id,
            'started_at' => now()->subDays(1),
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/children/{$child->id}/sessions");

        $response->assertOk();
        $data = $response->json('data');
        $this->assertEquals($second->id, $data[0]['id']);
        $this->assertEquals($first->id, $data[1]['id']);
    }

    public function test_store_creates_session(): void
    {
        $child = $this->createChild();

        $response = $this->withHeaders($this->authHeader())
            ->postJson("/api/children/{$child->id}/sessions", []);

        $response->assertCreated()
            ->assertJsonStructure(['id', 'started_at', 'ended_at', 'duration_seconds']);

        $this->assertDatabaseHas('child_sessions', [
            'child_id' => $child->id,
        ]);
    }

    public function test_store_with_custom_started_at(): void
    {
        $child = $this->createChild();
        $startedAt = '2025-01-15T10:30:00.000000Z';

        $response = $this->withHeaders($this->authHeader())
            ->postJson("/api/children/{$child->id}/sessions", [
                'started_at' => $startedAt,
            ]);

        $response->assertCreated();

        $session = ChildSession::where('child_id', $child->id)->first();
        $this->assertNotNull($session->started_at);
    }

    public function test_store_returns_403_for_other_users_child(): void
    {
        $otherUser = User::factory()->create();
        $avatar = Avatar::create([
            'name' => 'Lion',
            'image_url' => 'https://example.com/lion.png',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $otherChild = Child::create([
            'user_id' => $otherUser->id,
            'name' => 'Other Child',
            'date_of_birth' => '2018-01-01',
            'gender' => 'female',
            'avatar_id' => $avatar->id,
            'level' => 1,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->postJson("/api/children/{$otherChild->id}/sessions", []);

        $response->assertForbidden();
    }

    public function test_index_returns_403_for_other_users_child(): void
    {
        $otherUser = User::factory()->create();
        $avatar = Avatar::create([
            'name' => 'Lion',
            'image_url' => 'https://example.com/lion.png',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $otherChild = Child::create([
            'user_id' => $otherUser->id,
            'name' => 'Other Child',
            'date_of_birth' => '2018-01-01',
            'gender' => 'female',
            'avatar_id' => $avatar->id,
            'level' => 1,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/children/{$otherChild->id}/sessions");

        $response->assertForbidden();
    }

    public function test_index_does_not_return_other_childs_sessions(): void
    {
        $child = $this->createChild();
        $otherUser = User::factory()->create();
        $otherChild = Child::create([
            'user_id' => $otherUser->id,
            'name' => 'Other',
            'date_of_birth' => '2018-01-01',
            'gender' => 'female',
            'avatar_id' => $child->avatar_id,
            'level' => 1,
        ]);

        ChildSession::create([
            'child_id' => $otherChild->id,
            'started_at' => now(),
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/children/{$child->id}/sessions");

        $response->assertOk()
            ->assertJsonPath('data', []);
    }

    public function test_index_returns_401_without_auth(): void
    {
        $response = $this->getJson('/api/children/1/sessions');
        $response->assertUnauthorized();
    }

    public function test_store_returns_401_without_auth(): void
    {
        $response = $this->postJson('/api/children/1/sessions', []);
        $response->assertUnauthorized();
    }

    public function test_index_returns_404_for_nonexistent_child(): void
    {
        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/children/9999/sessions');

        $response->assertNotFound();
    }
}
