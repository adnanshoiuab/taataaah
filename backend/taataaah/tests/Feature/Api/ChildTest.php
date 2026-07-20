<?php

namespace Tests\Feature\Api;

use App\Models\Avatar;
use App\Models\Child;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChildTest extends TestCase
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

    private function createAvatar(array $overrides = []): Avatar
    {
        return Avatar::create(array_merge([
            'name' => 'Lion',
            'image_url' => 'https://example.com/lion.png',
            'sort_order' => 1,
            'is_active' => true,
        ], $overrides));
    }

    public function test_index_returns_empty_array_for_new_user(): void
    {
        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/children');

        $response->assertOk()->assertJson([]);
    }

    public function test_index_returns_user_children(): void
    {
        $avatar = $this->createAvatar();
        Child::create([
            'user_id' => $this->user->id,
            'name' => 'Ahmed',
            'date_of_birth' => '2018-06-15',
            'gender' => 'male',
            'avatar_id' => $avatar->id,
            'level' => 1,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/children');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Ahmed']);
    }

    public function test_index_does_not_return_other_users_children(): void
    {
        $avatar = $this->createAvatar();
        $otherUser = User::factory()->create();
        Child::create([
            'user_id' => $otherUser->id,
            'name' => 'Other Child',
            'date_of_birth' => '2019-01-01',
            'gender' => 'female',
            'avatar_id' => $avatar->id,
            'level' => 1,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/children');

        $response->assertOk()->assertJson([]);
    }

    public function test_store_creates_child_with_skill_stats(): void
    {
        $avatar = $this->createAvatar();

        $response = $this->withHeaders($this->authHeader())
            ->postJson('/api/children', [
                'name' => 'Sara',
                'date_of_birth' => '2017-03-20',
                'gender' => 'female',
                'avatar_id' => $avatar->id,
            ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'id', 'name', 'gender', 'level', 'skill_stats',
            ])
            ->assertJson([
                'name' => 'Sara',
                'gender' => 'female',
                'level' => 1,
            ]);

        $child = Child::where('name', 'Sara')->first();
        $this->assertNotNull($child);
        $this->assertEquals($this->user->id, $child->user_id);
        $this->assertDatabaseCount('child_skill_stats', 4);
    }

    public function test_store_initializes_four_skill_types(): void
    {
        $avatar = $this->createAvatar();

        $this->withHeaders($this->authHeader())
            ->postJson('/api/children', [
                'name' => 'Ali',
                'date_of_birth' => '2020-01-01',
                'gender' => 'male',
                'avatar_id' => $avatar->id,
            ]);

        $child = Child::where('name', 'Ali')->first();
        $skillTypes = $child->skillStats()->pluck('skill_type')->map(fn ($t) => $t->value)->sort()->values()->toArray();
        $this->assertEquals(['listening', 'phonetic_awareness', 'reading', 'writing'], $skillTypes);
    }

    public function test_store_with_custom_level(): void
    {
        $avatar = $this->createAvatar();

        $response = $this->withHeaders($this->authHeader())
            ->postJson('/api/children', [
                'name' => 'Omar',
                'date_of_birth' => '2016-05-10',
                'gender' => 'male',
                'avatar_id' => $avatar->id,
                'level' => 5,
            ]);

        $response->assertCreated()
            ->assertJson(['level' => 5]);
    }

    public function test_store_fails_without_name(): void
    {
        $avatar = $this->createAvatar();

        $response = $this->withHeaders($this->authHeader())
            ->postJson('/api/children', [
                'date_of_birth' => '2018-01-01',
                'gender' => 'male',
                'avatar_id' => $avatar->id,
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_store_fails_without_date_of_birth(): void
    {
        $avatar = $this->createAvatar();

        $response = $this->withHeaders($this->authHeader())
            ->postJson('/api/children', [
                'name' => 'Test',
                'gender' => 'male',
                'avatar_id' => $avatar->id,
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('date_of_birth');
    }

    public function test_store_fails_with_future_date_of_birth(): void
    {
        $avatar = $this->createAvatar();

        $response = $this->withHeaders($this->authHeader())
            ->postJson('/api/children', [
                'name' => 'Test',
                'date_of_birth' => now()->addYear()->format('Y-m-d'),
                'gender' => 'male',
                'avatar_id' => $avatar->id,
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('date_of_birth');
    }

    public function test_store_fails_with_invalid_gender(): void
    {
        $avatar = $this->createAvatar();

        $response = $this->withHeaders($this->authHeader())
            ->postJson('/api/children', [
                'name' => 'Test',
                'date_of_birth' => '2018-01-01',
                'gender' => 'other',
                'avatar_id' => $avatar->id,
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('gender');
    }

    public function test_store_fails_without_gender(): void
    {
        $avatar = $this->createAvatar();

        $response = $this->withHeaders($this->authHeader())
            ->postJson('/api/children', [
                'name' => 'Test',
                'date_of_birth' => '2018-01-01',
                'avatar_id' => $avatar->id,
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('gender');
    }

    public function test_store_fails_with_nonexistent_avatar(): void
    {
        $response = $this->withHeaders($this->authHeader())
            ->postJson('/api/children', [
                'name' => 'Test',
                'date_of_birth' => '2018-01-01',
                'gender' => 'male',
                'avatar_id' => 9999,
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('avatar_id');
    }

    public function test_store_fails_without_avatar_id(): void
    {
        $response = $this->withHeaders($this->authHeader())
            ->postJson('/api/children', [
                'name' => 'Test',
                'date_of_birth' => '2018-01-01',
                'gender' => 'male',
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('avatar_id');
    }

    public function test_show_returns_own_child(): void
    {
        $avatar = $this->createAvatar();
        $child = Child::create([
            'user_id' => $this->user->id,
            'name' => 'My Child',
            'date_of_birth' => '2018-06-15',
            'gender' => 'male',
            'avatar_id' => $avatar->id,
            'level' => 2,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/children/{$child->id}");

        $response->assertOk()
            ->assertJson([
                'name' => 'My Child',
                'level' => 2,
            ]);
    }

    public function test_show_returns_403_for_other_users_child(): void
    {
        $avatar = $this->createAvatar();
        $otherUser = User::factory()->create();
        $child = Child::create([
            'user_id' => $otherUser->id,
            'name' => 'Other Child',
            'date_of_birth' => '2019-01-01',
            'gender' => 'female',
            'avatar_id' => $avatar->id,
            'level' => 1,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/children/{$child->id}");

        $response->assertForbidden()
            ->assertJson(['message' => 'Forbidden']);
    }

    public function test_show_returns_404_for_nonexistent_child(): void
    {
        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/children/9999');

        $response->assertNotFound();
    }

    public function test_update_changes_child_fields(): void
    {
        $avatar = $this->createAvatar();
        $newAvatar = $this->createAvatar(['name' => 'Tiger', 'image_url' => 'https://example.com/tiger.png']);
        $child = Child::create([
            'user_id' => $this->user->id,
            'name' => 'Original Name',
            'date_of_birth' => '2018-06-15',
            'gender' => 'male',
            'avatar_id' => $avatar->id,
            'level' => 1,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->putJson("/api/children/{$child->id}", [
                'name' => 'Updated Name',
                'level' => 3,
                'avatar_id' => $newAvatar->id,
            ]);

        $response->assertOk()
            ->assertJson([
                'name' => 'Updated Name',
                'level' => 3,
            ]);

        $child->refresh();
        $this->assertEquals('Updated Name', $child->name);
        $this->assertEquals(3, $child->level);
        $this->assertEquals($newAvatar->id, $child->avatar_id);
    }

    public function test_update_returns_403_for_other_users_child(): void
    {
        $avatar = $this->createAvatar();
        $otherUser = User::factory()->create();
        $child = Child::create([
            'user_id' => $otherUser->id,
            'name' => 'Other Child',
            'date_of_birth' => '2019-01-01',
            'gender' => 'female',
            'avatar_id' => $avatar->id,
            'level' => 1,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->putJson("/api/children/{$child->id}", [
                'name' => 'Hacked',
            ]);

        $response->assertForbidden();
    }

    public function test_destroy_soft_deletes_child(): void
    {
        $avatar = $this->createAvatar();
        $child = Child::create([
            'user_id' => $this->user->id,
            'name' => 'To Delete',
            'date_of_birth' => '2018-06-15',
            'gender' => 'male',
            'avatar_id' => $avatar->id,
            'level' => 1,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->deleteJson("/api/children/{$child->id}");

        $response->assertOk()
            ->assertJson(['message' => 'Child deleted']);

        $this->assertSoftDeleted('children', ['id' => $child->id]);
    }

    public function test_destroy_returns_403_for_other_users_child(): void
    {
        $avatar = $this->createAvatar();
        $otherUser = User::factory()->create();
        $child = Child::create([
            'user_id' => $otherUser->id,
            'name' => 'Other Child',
            'date_of_birth' => '2019-01-01',
            'gender' => 'female',
            'avatar_id' => $avatar->id,
            'level' => 1,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->deleteJson("/api/children/{$child->id}");

        $response->assertForbidden();
        $this->assertDatabaseHas('children', ['id' => $child->id, 'deleted_at' => null]);
    }

    public function test_index_returns_401_without_auth(): void
    {
        $response = $this->getJson('/api/children');
        $response->assertUnauthorized();
    }

    public function test_store_returns_401_without_auth(): void
    {
        $response = $this->postJson('/api/children', [
            'name' => 'Test',
            'date_of_birth' => '2018-01-01',
            'gender' => 'male',
            'avatar_id' => 1,
        ]);
        $response->assertUnauthorized();
    }
}