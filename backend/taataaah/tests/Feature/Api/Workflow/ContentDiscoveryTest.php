<?php

namespace Tests\Feature\Api\Workflow;

class ContentDiscoveryTest extends WorkflowTestCase
{
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $unique = uniqid();
        $email = "content-{$unique}@test.com";
        $auth = $this->register('Content Parent', $email);
        $this->token = $auth['token'];
    }

    public function test_browse_avatars(): void
    {
        $response = $this->authGet('/api/avatars', $this->token);
        $response->assertOk();

        $avatars = $response->json();
        $this->assertIsArray($avatars);

        if (count($avatars) > 0) {
            $this->assertArrayHasKey('id', $avatars[0]);
            $this->assertArrayHasKey('name', $avatars[0]);
            $this->assertArrayHasKey('image_url', $avatars[0]);
        }
    }

    public function test_browse_learning_modules(): void
    {
        $response = $this->authGet('/api/learning-modules', $this->token);
        $response->assertOk();

        $data = $response->json();
        $modules = $data['data'] ?? $data;
        $this->assertIsArray($modules);

        if (count($modules) > 0) {
            $this->assertArrayHasKey('id', $modules[0]);
            $this->assertArrayHasKey('name', $modules[0]);
            $this->assertArrayHasKey('sort_order', $modules[0]);
        }
    }

    public function test_browse_learning_module_detail(): void
    {
        $listResponse = $this->authGet('/api/learning-modules', $this->token);
        $modules = $listResponse->json('data', $listResponse->json());

        if (empty($modules)) {
            $this->markTestSkipped('No learning modules available');
        }

        $moduleId = $modules[0]['id'];
        $response = $this->authGet("/api/learning-modules/{$moduleId}", $this->token);
        $response->assertOk();

        $detail = $response->json();
        $this->assertArrayHasKey('id', $detail);
        $this->assertArrayHasKey('name', $detail);
        $this->assertArrayHasKey('exercise_categories', $detail);
    }

    public function test_browse_exercise_categories(): void
    {
        $response = $this->authGet('/api/exercise-categories', $this->token);
        $response->assertOk();

        $data = $response->json();
        $categories = $data['data'] ?? $data;
        $this->assertIsArray($categories);

        if (count($categories) > 0) {
            $this->assertArrayHasKey('id', $categories[0]);
            $this->assertArrayHasKey('name', $categories[0]);
            $this->assertArrayHasKey('sort_order', $categories[0]);
        }
    }

    public function test_browse_exercises(): void
    {
        $response = $this->authGet('/api/exercises', $this->token);
        $response->assertOk();

        $data = $response->json();
        $exercises = $data['data'] ?? $data;
        $this->assertIsArray($exercises);

        if (count($exercises) > 0) {
            $this->assertArrayHasKey('id', $exercises[0]);
            $this->assertArrayHasKey('title', $exercises[0]);
            $this->assertArrayHasKey('difficulty', $exercises[0]);
            $this->assertArrayHasKey('type', $exercises[0]);
        }
    }

    public function test_browse_exercise_detail(): void
    {
        $listResponse = $this->authGet('/api/exercises', $this->token);
        $exercises = $listResponse->json('data', $listResponse->json());

        if (empty($exercises)) {
            $this->markTestSkipped('No exercises available');
        }

        $exerciseId = $exercises[0]['id'];
        $response = $this->authGet("/api/exercises/{$exerciseId}", $this->token);
        $response->assertOk();

        $detail = $response->json();
        $this->assertArrayHasKey('id', $detail);
        $this->assertArrayHasKey('title', $detail);
        $this->assertArrayHasKey('options', $detail);
        $this->assertIsArray($detail['options']);
    }

    public function test_browse_letters(): void
    {
        $response = $this->authGet('/api/letters', $this->token);
        $response->assertOk();

        $data = $response->json();
        $letters = $data['data'] ?? $data;
        $this->assertIsArray($letters);

        if (count($letters) > 0) {
            $this->assertArrayHasKey('id', $letters[0]);
            $this->assertArrayHasKey('name', $letters[0]);
            $this->assertArrayHasKey('character', $letters[0]);
            $this->assertArrayHasKey('transliteration', $letters[0]);
        }
    }

    public function test_browse_letter_groups(): void
    {
        $response = $this->authGet('/api/letter-groups', $this->token);
        $response->assertOk();

        $data = $response->json();
        $groups = $data['data'] ?? $data;
        $this->assertIsArray($groups);

        if (count($groups) > 0) {
            $this->assertArrayHasKey('id', $groups[0]);
            $this->assertArrayHasKey('name', $groups[0]);
            $this->assertArrayHasKey('letters', $groups[0]);
        }
    }

    public function test_browse_vocabulary_words(): void
    {
        $response = $this->authGet('/api/vocabulary-words', $this->token);
        $response->assertOk();

        $data = $response->json();
        $words = $data['data'] ?? $data;
        $this->assertIsArray($words);

        if (count($words) > 0) {
            $this->assertArrayHasKey('id', $words[0]);
            $this->assertArrayHasKey('word', $words[0]);
            $this->assertArrayHasKey('translation', $words[0]);
            $this->assertArrayHasKey('difficulty', $words[0]);
        }
    }

    public function test_browse_stories(): void
    {
        $response = $this->authGet('/api/stories', $this->token);
        $response->assertOk();

        $data = $response->json();
        $stories = $data['data'] ?? $data;
        $this->assertIsArray($stories);

        if (count($stories) > 0) {
            $this->assertArrayHasKey('id', $stories[0]);
            $this->assertArrayHasKey('title', $stories[0]);
            $this->assertArrayHasKey('content', $stories[0]);
            $this->assertArrayHasKey('difficulty', $stories[0]);
        }
    }

    public function test_browse_story_detail(): void
    {
        $listResponse = $this->authGet('/api/stories', $this->token);
        $stories = $listResponse->json('data', $listResponse->json());

        if (empty($stories)) {
            $this->markTestSkipped('No stories available');
        }

        $storyId = $stories[0]['id'];
        $response = $this->authGet("/api/stories/{$storyId}", $this->token);
        $response->assertOk();

        $detail = $response->json();
        $this->assertArrayHasKey('id', $detail);
        $this->assertArrayHasKey('title', $detail);
        $this->assertArrayHasKey('content', $detail);
        $this->assertArrayHasKey('questions', $detail);
        $this->assertIsArray($detail['questions']);
    }

    public function test_all_content_endpoints_require_auth(): void
    {
        $endpoints = [
            '/api/avatars',
            '/api/learning-modules',
            '/api/exercise-categories',
            '/api/exercises',
            '/api/letters',
            '/api/letter-groups',
            '/api/vocabulary-words',
            '/api/stories',
        ];

        foreach ($endpoints as $endpoint) {
            $response = $this->getJson($endpoint);
            $response->assertStatus(401, "Expected 401 for {$endpoint}");
        }
    }
}
