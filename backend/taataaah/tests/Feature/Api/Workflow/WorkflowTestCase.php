<?php

namespace Tests\Feature\Api\Workflow;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class WorkflowTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // This suite relies on real content (avatars, exercises, stories,
        // missions) already existing in the DB rather than creating its own
        // fixtures inline (unlike ChildTest/ChildSessionTest etc., which
        // create an Avatar directly). RefreshDatabase only rebuilds the
        // schema - it never seeds data - so without this call every helper
        // below (createChild, getFirstExercise, getFirstStory, getFirstMission)
        // fails with "No X found in database. Seed X first."
        //
        // If this still comes up empty after adding this call, check that
        // DatabaseSeeder actually seeds avatars, exercises + exercise_options,
        // stories + story_questions + story_answers, and daily_missions.
        $this->seed();
    }

    protected function register(string $name = 'Test User', string $email = 'test@example.com', string $password = 'password123'): array
    {
        $response = $this->postJson('/api/register', [
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $password,
        ]);

        $response->assertCreated();

        return [
            'token' => $response->json('token'),
            'user' => $response->json('user'),
        ];
    }

    protected function login(string $email = 'test@example.com', string $password = 'password123'): array
    {
        $response = $this->postJson('/api/login', [
            'email' => $email,
            'password' => $password,
        ]);

        $response->assertOk();

        return [
            'token' => $response->json('token'),
            'user' => $response->json('user'),
        ];
    }

    /**
     * Sanctum's guard (Illuminate\Auth\RequestGuard under the hood) caches
     * the resolved user the first time authentication succeeds, and keeps
     * returning that cached user for the rest of the Application container's
     * lifetime. Within a single PHPUnit test method, every simulated request
     * shares that same container - so once one authenticated call succeeds,
     * later calls in the same test (even after the token has been deleted,
     * e.g. via logout) get the stale cached user instead of a real re-check.
     *
     * A real client hitting the live server never hits this - each request
     * there is a fresh PHP process with no shared guard state. This is
     * purely a testing artifact, so we work around it here by forcing the
     * guard to forget its cached resolution before every simulated request,
     * which makes each call re-validate the token like a genuine request would.
     */
    private function forgetAuthGuards(): void
    {
        $this->app['auth']->forgetGuards();
    }

    protected function authGet(string $url, string $token): \Illuminate\Testing\TestResponse
    {
        $this->forgetAuthGuards();

        return $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson($url);
    }

    protected function authPost(string $url, array $data, string $token): \Illuminate\Testing\TestResponse
    {
        $this->forgetAuthGuards();

        return $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson($url, $data);
    }

    protected function authPut(string $url, array $data, string $token): \Illuminate\Testing\TestResponse
    {
        $this->forgetAuthGuards();

        return $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson($url, $data);
    }

    protected function authDelete(string $url, string $token): \Illuminate\Testing\TestResponse
    {
        $this->forgetAuthGuards();

        return $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson($url);
    }

    protected function createChild(string $token, array $overrides = []): array
    {
        $avatarResponse = $this->authGet('/api/avatars', $token);
        $avatarResponse->assertOk();
        $avatars = $avatarResponse->json();
        $this->assertNotEmpty($avatars, 'No avatars found in database. Seed avatars first.');

        $data = array_merge([
            'name' => 'Test Child',
            'date_of_birth' => now()->subYears(5)->toDateString(),
            'gender' => 'male',
            'avatar_id' => $avatars[0]['id'],
        ], $overrides);

        $response = $this->authPost('/api/children', $data, $token);
        $response->assertCreated();

        return $response->json();
    }

    protected function createChildSession(string $token, int $childId): array
    {
        $response = $this->authPost("/api/children/{$childId}/sessions", [], $token);
        $response->assertCreated();

        return $response->json();
    }

    protected function getFirstExercise(string $token): array
    {
        $response = $this->authGet('/api/exercises', $token);
        $response->assertOk();

        $exercises = $response->json('data', $response->json());
        $this->assertIsArray($exercises);
        $this->assertNotEmpty($exercises, 'No exercises found in database. Seed exercises first.');

        return $exercises[0];
    }

    protected function getFirstStory(string $token): array
    {
        $response = $this->authGet('/api/stories', $token);
        $response->assertOk();

        $stories = $response->json('data', $response->json());
        $this->assertIsArray($stories);
        $this->assertNotEmpty($stories, 'No stories found in database. Seed stories first.');

        return $stories[0];
    }

    protected function getFirstMission(string $token, int $childId): array
    {
        $response = $this->authGet("/api/children/{$childId}/missions/today", $token);
        $response->assertOk();

        $missions = $response->json('missions', []);
        $this->assertNotEmpty($missions, 'No missions available for today');

        return $missions[0];
    }
}