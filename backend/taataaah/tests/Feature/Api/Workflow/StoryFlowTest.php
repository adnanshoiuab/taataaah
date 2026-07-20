<?php

namespace Tests\Feature\Api\Workflow;

use Illuminate\Support\Facades\DB;

class StoryFlowTest extends WorkflowTestCase
{
    public function test_story_reading_flow(): void
    {
        $unique = uniqid();
        $email = "story-{$unique}@test.com";

        $auth = $this->register('Story Parent', $email);
        $token = $auth['token'];

        $child = $this->createChild($token, ['name' => 'Story Child']);
        $childId = $child['id'];
        $session = $this->createChildSession($token, $childId);
        $sessionId = $session['id'];

        $storiesResponse = $this->authGet('/api/stories', $token);
        $storiesResponse->assertOk();
        $storiesData = $storiesResponse->json();
        $stories = $storiesData['data'] ?? $storiesData;
        $this->assertNotEmpty($stories);

        $storyId = $stories[0]['id'];
        $this->assertDatabaseHas('stories', ['id' => $storyId]);

        $detailResponse = $this->authGet("/api/stories/{$storyId}", $token);
        $detailResponse->assertOk();
        $detail = $detailResponse->json();
        $this->assertArrayHasKey('questions', $detail);
        $this->assertNotEmpty($detail['questions']);

        $question = $detail['questions'][0];
        $questionId = $question['id'];
        $this->assertNotEmpty($question['answers']);

        $answerId = $question['answers'][0]['id'];

        $correctAnswer = DB::table('story_answers')
            ->where('story_question_id', $questionId)
            ->where('is_correct', true)
            ->first();

        $attemptAnswerId = $correctAnswer ? $correctAnswer->id : $answerId;

        $attemptResponse = $this->authPost("/api/children/{$childId}/story-attempts", [
            'child_session_id' => $sessionId,
            'story_id' => $storyId,
            'story_question_id' => $questionId,
            'story_answer_id' => $attemptAnswerId,
            'time_taken_seconds' => 20,
        ], $token);

        $attemptResponse->assertCreated();
        $attempt = $attemptResponse->json();
        $this->assertArrayHasKey('is_correct', $attempt);
        $this->assertEquals(1, $attempt['attempt_number']);

        $this->assertDatabaseHas('child_story_attempts', [
            'child_id' => $childId,
            'child_session_id' => $sessionId,
            'story_id' => $storyId,
            'story_question_id' => $questionId,
            'story_answer_id' => $attemptAnswerId,
        ]);

        $listResponse = $this->authGet("/api/children/{$childId}/story-attempts", $token);
        $listResponse->assertOk();
        $attempts = $listResponse->json('data', $listResponse->json());
        $this->assertNotEmpty($attempts);
        $this->assertEquals($storyId, $attempts[0]['story_id']);
    }

    public function test_multiple_story_attempts(): void
    {
        $unique = uniqid();
        $email = "multistory-{$unique}@test.com";

        $auth = $this->register('MultiStory Parent', $email);
        $token = $auth['token'];

        $child = $this->createChild($token);
        $childId = $child['id'];
        $session = $this->createChildSession($token, $childId);
        $sessionId = $session['id'];

        $story = $this->getFirstStory($token);
        $storyId = $story['id'];

        $detail = $this->authGet("/api/stories/{$storyId}", $token)->json();
        $questions = $detail['questions'];
        $this->assertNotEmpty($questions);

        $attemptedQuestions = 0;

        foreach ($questions as $question) {
            if (empty($question['answers'])) {
                continue;
            }

            $answerId = $question['answers'][0]['id'];

            $this->authPost("/api/children/{$childId}/story-attempts", [
                'child_session_id' => $sessionId,
                'story_id' => $storyId,
                'story_question_id' => $question['id'],
                'story_answer_id' => $answerId,
            ], $token)->assertCreated();

            $attemptedQuestions++;
        }

        if ($attemptedQuestions === 0) {
            $this->markTestSkipped('No questions with answers found');
        }

        $this->assertDatabaseCount('child_story_attempts', $attemptedQuestions);

        $attemptsInDb = DB::table('child_story_attempts')
            ->where('child_id', $childId)
            ->where('story_id', $storyId)
            ->count();

        $this->assertEquals($attemptedQuestions, $attemptsInDb);
    }

    public function test_story_attempt_includes_related_data(): void
    {
        $unique = uniqid();
        $email = "storydata-{$unique}@test.com";

        $auth = $this->register('StoryData Parent', $email);
        $token = $auth['token'];

        $child = $this->createChild($token);
        $childId = $child['id'];
        $session = $this->createChildSession($token, $childId);
        $sessionId = $session['id'];

        $story = $this->getFirstStory($token);
        $storyId = $story['id'];

        $detail = $this->authGet("/api/stories/{$storyId}", $token)->json();
        $question = $detail['questions'][0];
        $answerId = $question['answers'][0]['id'];

        $this->authPost("/api/children/{$childId}/story-attempts", [
            'child_session_id' => $sessionId,
            'story_id' => $storyId,
            'story_question_id' => $question['id'],
            'story_answer_id' => $answerId,
        ], $token)->assertCreated();

        $listResponse = $this->authGet("/api/children/{$childId}/story-attempts", $token);
        $listResponse->assertOk();

        $attempts = $listResponse->json('data', $listResponse->json());
        $firstAttempt = $attempts[0];

        $this->assertArrayHasKey('question', $firstAttempt);
        $this->assertArrayHasKey('selected_answer', $firstAttempt);
        $this->assertArrayHasKey('id', $firstAttempt['selected_answer']);
        $this->assertArrayHasKey('text', $firstAttempt['selected_answer']);
    }
}
