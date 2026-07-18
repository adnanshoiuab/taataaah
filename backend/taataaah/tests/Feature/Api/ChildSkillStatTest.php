<?php

namespace Tests\Feature\Api;

use App\Models\Avatar;
use App\Models\Child;
use App\Models\ChildSkillStat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChildSkillStatTest extends TestCase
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

    public function test_index_returns_skill_stats_for_child(): void
    {
        $child = $this->createChild();

        ChildSkillStat::create([
            'child_id' => $child->id,
            'skill_type' => 'reading',
            'score' => 75,
            'attempts_count' => 20,
            'correct_count' => 15,
            'last_practiced_at' => now(),
        ]);

        ChildSkillStat::create([
            'child_id' => $child->id,
            'skill_type' => 'writing',
            'score' => 50,
            'attempts_count' => 10,
            'correct_count' => 5,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/children/{$child->id}/skill-stats");

        $response->assertOk()
            ->assertJsonCount(2)
            ->assertJsonFragment([
                'skill_type' => 'reading',
                'score' => 75,
                'attempts_count' => 20,
                'correct_count' => 15,
            ])
            ->assertJsonFragment([
                'skill_type' => 'writing',
                'score' => 50,
                'attempts_count' => 10,
                'correct_count' => 5,
            ]);
    }

    public function test_index_returns_empty_array_when_no_stats(): void
    {
        $child = $this->createChild();

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/children/{$child->id}/skill-stats");

        $response->assertOk()->assertJson([]);
    }

    public function test_index_includes_accuracy_in_response(): void
    {
        $child = $this->createChild();

        ChildSkillStat::create([
            'child_id' => $child->id,
            'skill_type' => 'reading',
            'score' => 80,
            'attempts_count' => 10,
            'correct_count' => 8,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/children/{$child->id}/skill-stats");

        $response->assertOk()
            ->assertJsonFragment([
                'accuracy' => 80.0,
            ]);
    }

    public function test_index_returns_zero_accuracy_when_no_attempts(): void
    {
        $child = $this->createChild();

        ChildSkillStat::create([
            'child_id' => $child->id,
            'skill_type' => 'reading',
            'score' => 0,
            'attempts_count' => 0,
            'correct_count' => 0,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/children/{$child->id}/skill-stats");

        $response->assertOk()
            ->assertJsonFragment([
                'accuracy' => 0,
            ]);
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
            ->getJson("/api/children/{$otherChild->id}/skill-stats");

        $response->assertForbidden()
            ->assertJson(['message' => 'Forbidden']);
    }

    public function test_index_returns_401_without_auth(): void
    {
        $response = $this->getJson('/api/children/1/skill-stats');
        $response->assertUnauthorized();
    }

    public function test_index_returns_404_for_nonexistent_child(): void
    {
        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/children/9999/skill-stats');

        $response->assertNotFound();
    }
}
