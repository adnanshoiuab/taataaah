<?php

namespace Tests\Feature\Api\Workflow;

use Illuminate\Support\Facades\DB;

class WorkflowFailureTest extends WorkflowTestCase
{
    public function test_access_me_without_token_returns_401(): void
    {
        $response = $this->getJson('/api/me');
        $response->assertStatus(401);
    }

    public function test_access_children_without_token_returns_401(): void
    {
        $response = $this->getJson('/api/children');
        $response->assertStatus(401);
    }

    public function test_access_skill_stats_without_token_returns_401(): void
    {
        $response = $this->getJson('/api/children/1/skill-stats');
        $response->assertStatus(401);
    }

    public function test_access_sessions_without_token_returns_401(): void
    {
        $response = $this->getJson('/api/children/1/sessions');
        $response->assertStatus(401);
    }

    public function test_access_missions_without_token_returns_401(): void
    {
        $response = $this->getJson('/api/children/1/missions');
        $response->assertStatus(401);
    }

    public function test_logout_then_access_protected_endpoint_returns_401(): void
    {
        $unique = uniqid();
        $email = "logout-{$unique}@test.com";

        $auth = $this->register('Logout User', $email);
        $token = $auth['token'];

        $meResponse = $this->authGet('/api/me', $token);
        $meResponse->assertOk();

        $this->authPost('/api/logout', [], $token)->assertOk();

        $protectedResponse = $this->authGet('/api/me', $token);
        $protectedResponse->assertStatus(401);
    }

    public function test_access_other_users_child_returns_403(): void
    {
        $unique = uniqid();

        $auth1 = $this->register('User One', "user1-{$unique}@test.com");
        $token1 = $auth1['token'];
        $child1 = $this->createChild($token1, ['name' => 'Child One']);

        $auth2 = $this->register('User Two', "user2-{$unique}@test.com");
        $token2 = $auth2['token'];

        $response = $this->authGet("/api/children/{$child1['id']}", $token2);
        $response->assertStatus(403);
    }

    public function test_update_other_users_child_returns_403(): void
    {
        $unique = uniqid();

        $auth1 = $this->register('Owner', "owner-{$unique}@test.com");
        $child1 = $this->createChild($auth1['token'], ['name' => 'Owned Child']);

        $auth2 = $this->register('Attacker', "attacker-{$unique}@test.com");

        $response = $this->authPut("/api/children/{$child1['id']}", [
            'name' => 'Hacked Child',
        ], $auth2['token']);

        $response->assertStatus(403);

        $this->assertDatabaseHas('children', [
            'id' => $child1['id'],
            'name' => 'Owned Child',
        ]);
    }

    public function test_delete_other_users_child_returns_403(): void
    {
        $unique = uniqid();

        $auth1 = $this->register('Delete Owner', "delowner-{$unique}@test.com");
        $child1 = $this->createChild($auth1['token']);

        $auth2 = $this->register('Delete Attacker', "delattacker-{$unique}@test.com");

        $response = $this->authDelete("/api/children/{$child1['id']}", $auth2['token']);
        $response->assertStatus(403);

        $this->assertDatabaseHas('children', ['id' => $child1['id']]);
    }

    public function test_submit_exercise_with_invalid_session_returns_422(): void
    {
        $unique = uniqid();
        $email = "invalidsession-{$unique}@test.com";

        $auth = $this->register('InvalidSession User', $email);
        $token = $auth['token'];
        $child = $this->createChild($token);
        $childId = $child['id'];

        $exercise = $this->getFirstExercise($token);
        $option = DB::table('exercise_options')
            ->where('exercise_id', $exercise['id'])
            ->first();

        $this->assertNotNull($option);

        $response = $this->authPost("/api/children/{$childId}/exercise-attempts", [
            'child_session_id' => 999999,
            'exercise_id' => $exercise['id'],
            'exercise_option_id' => $option->id,
        ], $token);

        $response->assertStatus(422);
    }

    public function test_submit_exercise_with_wrong_option_returns_422(): void
    {
        $unique = uniqid();
        $email = "wrongoption-{$unique}@test.com";

        $auth = $this->register('WrongOption User', $email);
        $token = $auth['token'];
        $child = $this->createChild($token);
        $session = $this->createChildSession($token, $child['id']);

        $exercise = $this->getFirstExercise($token);

        $otherExercise = DB::table('exercises')->where('id', '!=', $exercise['id'])->first();

        if (!$otherExercise) {
            $this->markTestSkipped('Need at least 2 exercises for this test');
        }

        $wrongOption = DB::table('exercise_options')
            ->where('exercise_id', $otherExercise->id)
            ->first();

        $this->assertNotNull($wrongOption);

        $response = $this->authPost("/api/children/{$child['id']}/exercise-attempts", [
            'child_session_id' => $session['id'],
            'exercise_id' => $exercise['id'],
            'exercise_option_id' => $wrongOption->id,
        ], $token);

        $response->assertStatus(422);
        $response->assertJsonFragment(['message' => 'Option does not belong to this exercise']);
    }

    public function test_submit_story_with_wrong_answer_returns_422(): void
    {
        $unique = uniqid();
        $email = "wronganswer-{$unique}@test.com";

        $auth = $this->register('WrongAnswer User', $email);
        $token = $auth['token'];
        $child = $this->createChild($token);
        $session = $this->createChildSession($token, $child['id']);

        $story = $this->getFirstStory($token);
        $detail = $this->authGet("/api/stories/{$story['id']}", $token)->json();

        if (empty($detail['questions'])) {
            $this->markTestSkipped('No questions in story');
        }

        $question = $detail['questions'][0];
        $wrongQuestion = collect($detail['questions'])->firstWhere('id', '!=', $question['id']);

        if (!$wrongQuestion || empty($wrongQuestion['answers'])) {
            $this->markTestSkipped('Need at least 2 questions for this test');
        }

        $answerId = $wrongQuestion['answers'][0]['id'];

        $response = $this->authPost("/api/children/{$child['id']}/story-attempts", [
            'child_session_id' => $session['id'],
            'story_id' => $story['id'],
            'story_question_id' => $question['id'],
            'story_answer_id' => $answerId,
        ], $token);

        $response->assertStatus(422);
        $response->assertJsonFragment(['message' => 'Answer does not belong to this question']);
    }

    public function test_register_with_duplicate_email_returns_422(): void
    {
        $unique = uniqid();
        $email = "dup-{$unique}@test.com";

        $this->register('First User', $email);

        $response = $this->postJson('/api/register', [
            'name' => 'Second User',
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(422);
    }

    public function test_login_with_wrong_password_returns_401(): void
    {
        $unique = uniqid();
        $email = "wrongpass-{$unique}@test.com";

        $this->register('WrongPass User', $email, 'correctpassword');

        $response = $this->postJson('/api/login', [
            'email' => $email,
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401);
    }

    public function test_create_child_without_required_fields_returns_422(): void
    {
        $unique = uniqid();
        $email = "nochild-{$unique}@test.com";

        $auth = $this->register('NoChild User', $email);

        $response = $this->authPost('/api/children', [], $auth['token']);
        $response->assertStatus(422);
    }

    public function test_nonexistent_child_returns_404(): void
    {
        $unique = uniqid();
        $email = "notfound-{$unique}@test.com";

        $auth = $this->register('NotFound User', $email);

        $response = $this->authGet('/api/children/999999', $auth['token']);
        $response->assertStatus(404);
    }

    public function test_unauthenticated_user_cannot_complete_mission(): void
    {
        $response = $this->postJson('/api/missions/1/complete', []);
        $response->assertStatus(401);
    }

    public function test_unauthenticated_user_cannot_submit_exercise(): void
    {
        $response = $this->postJson('/api/children/1/exercise-attempts', [
            'child_session_id' => 1,
            'exercise_id' => 1,
            'exercise_option_id' => 1,
        ]);
        $response->assertStatus(401);
    }

    public function test_unauthenticated_user_cannot_submit_story(): void
    {
        $response = $this->postJson('/api/children/1/story-attempts', [
            'child_session_id' => 1,
            'story_id' => 1,
            'story_question_id' => 1,
            'story_answer_id' => 1,
        ]);
        $response->assertStatus(401);
    }
}
