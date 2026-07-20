<?php

namespace Tests\Feature\Api\Workflow;

use Illuminate\Support\Facades\DB;

class ExerciseFlowTest extends WorkflowTestCase
{
    public function test_exercise_learning_flow(): void
    {
        $unique = uniqid();
        $email = "exercise-{$unique}@test.com";

        $auth = $this->register('Exercise Parent', $email);
        $token = $auth['token'];

        $child = $this->createChild($token, ['name' => 'Exercise Child']);
        $childId = $child['id'];

        $session = $this->createChildSession($token, $childId);
        $sessionId = $session['id'];
        $this->assertNotEmpty($sessionId);

        $exercisesResponse = $this->authGet('/api/exercises', $token);
        $exercisesResponse->assertOk();
        $exercisesData = $exercisesResponse->json();
        $exercises = $exercisesData['data'] ?? $exercisesData;
        $this->assertNotEmpty($exercises);

        $exerciseId = $exercises[0]['id'];
        $this->assertDatabaseHas('exercises', ['id' => $exerciseId]);

        $detailResponse = $this->authGet("/api/exercises/{$exerciseId}", $token);
        $detailResponse->assertOk();
        $detail = $detailResponse->json();
        $this->assertArrayHasKey('options', $detail);
        $this->assertNotEmpty($detail['options']);

        $correctOption = DB::table('exercise_options')
            ->where('exercise_id', $exerciseId)
            ->where('is_correct', true)
            ->first();

        $this->assertNotNull($correctOption, 'No correct option found for exercise');

        $statsBefore = $this->authGet("/api/children/{$childId}/skill-stats", $token)->json();
        $readingBefore = collect($statsBefore)->firstWhere('skill_type', 'reading');
        $attemptsBefore = $readingBefore['attempts_count'] ?? 0;

        $attemptResponse = $this->authPost("/api/children/{$childId}/exercise-attempts", [
            'child_session_id' => $sessionId,
            'exercise_id' => $exerciseId,
            'exercise_option_id' => $correctOption->id,
            'time_taken_seconds' => 10,
        ], $token);

        $attemptResponse->assertCreated();
        $attempt = $attemptResponse->json();
        $this->assertTrue($attempt['is_correct']);
        $this->assertEquals(1, $attempt['attempt_number']);

        $this->assertDatabaseHas('child_exercise_attempts', [
            'child_id' => $childId,
            'child_session_id' => $sessionId,
            'exercise_id' => $exerciseId,
            'exercise_option_id' => $correctOption->id,
            'is_correct' => true,
        ]);

        $statsAfter = $this->authGet("/api/children/{$childId}/skill-stats", $token)->json();
        $readingAfter = collect($statsAfter)->firstWhere('skill_type', 'reading');
        $this->assertGreaterThan($attemptsBefore, $readingAfter['attempts_count']);
        $this->assertGreaterThan(0, $readingAfter['correct_count']);
    }

    public function test_incorrect_answer_updates_stats(): void
    {
        $unique = uniqid();
        $email = "incorrect-{$unique}@test.com";

        $auth = $this->register('Incorrect Parent', $email);
        $token = $auth['token'];

        $child = $this->createChild($token);
        $childId = $child['id'];
        $session = $this->createChildSession($token, $childId);
        $sessionId = $session['id'];

        $exercise = $this->getFirstExercise($token);
        $exerciseId = $exercise['id'];

        $wrongOption = DB::table('exercise_options')
            ->where('exercise_id', $exerciseId)
            ->where('is_correct', false)
            ->first();

        if (!$wrongOption) {
            $this->markTestSkipped('No wrong option available for this exercise');
        }

        $attemptResponse = $this->authPost("/api/children/{$childId}/exercise-attempts", [
            'child_session_id' => $sessionId,
            'exercise_id' => $exerciseId,
            'exercise_option_id' => $wrongOption->id,
        ], $token);

        $attemptResponse->assertCreated();
        $this->assertFalse($attemptResponse->json('is_correct'));

        $this->assertDatabaseHas('child_exercise_attempts', [
            'child_id' => $childId,
            'exercise_id' => $exerciseId,
            'is_correct' => false,
        ]);

        $stats = $this->authGet("/api/children/{$childId}/skill-stats", $token)->json();
        $reading = collect($stats)->firstWhere('skill_type', 'reading');
        $this->assertEquals(1, $reading['attempts_count']);
        $this->assertEquals(0, $reading['correct_count']);
    }

    public function test_multiple_attempts_increment_attempt_number(): void
    {
        $unique = uniqid();
        $email = "multi-{$unique}@test.com";

        $auth = $this->register('Multi Parent', $email);
        $token = $auth['token'];

        $child = $this->createChild($token);
        $childId = $child['id'];
        $session = $this->createChildSession($token, $childId);
        $sessionId = $session['id'];

        $exercise = $this->getFirstExercise($token);
        $exerciseId = $exercise['id'];

        $option = DB::table('exercise_options')
            ->where('exercise_id', $exerciseId)
            ->first();

        $this->assertNotNull($option);

        $this->authPost("/api/children/{$childId}/exercise-attempts", [
            'child_session_id' => $sessionId,
            'exercise_id' => $exerciseId,
            'exercise_option_id' => $option->id,
        ], $token)->assertCreated();

        $this->authPost("/api/children/{$childId}/exercise-attempts", [
            'child_session_id' => $sessionId,
            'exercise_id' => $exerciseId,
            'exercise_option_id' => $option->id,
        ], $token)->assertCreated();

        $this->authPost("/api/children/{$childId}/exercise-attempts", [
            'child_session_id' => $sessionId,
            'exercise_id' => $exerciseId,
            'exercise_option_id' => $option->id,
        ], $token)->assertCreated();

        $this->assertDatabaseCount('child_exercise_attempts', 3);

        $attempts = DB::table('child_exercise_attempts')
            ->where('child_id', $childId)
            ->where('exercise_id', $exerciseId)
            ->orderBy('attempt_number')
            ->pluck('attempt_number')
            ->toArray();

        $this->assertEquals([1, 2, 3], $attempts);
    }

    public function test_skill_stats_accuracy_reflects_results(): void
    {
        $unique = uniqid();
        $email = "accuracy-{$unique}@test.com";

        $auth = $this->register('Accuracy Parent', $email);
        $token = $auth['token'];

        $child = $this->createChild($token);
        $childId = $child['id'];
        $session = $this->createChildSession($token, $childId);
        $sessionId = $session['id'];

        $exercise = $this->getFirstExercise($token);
        $exerciseId = $exercise['id'];

        $correctOption = DB::table('exercise_options')
            ->where('exercise_id', $exerciseId)
            ->where('is_correct', true)
            ->first();

        $wrongOption = DB::table('exercise_options')
            ->where('exercise_id', $exerciseId)
            ->where('is_correct', false)
            ->first();

        if (!$correctOption || !$wrongOption) {
            $this->markTestSkipped('Need both correct and wrong options for this test');
        }

        $this->authPost("/api/children/{$childId}/exercise-attempts", [
            'child_session_id' => $sessionId,
            'exercise_id' => $exerciseId,
            'exercise_option_id' => $correctOption->id,
        ], $token)->assertCreated();

        $this->authPost("/api/children/{$childId}/exercise-attempts", [
            'child_session_id' => $sessionId,
            'exercise_id' => $exerciseId,
            'exercise_option_id' => $wrongOption->id,
        ], $token)->assertCreated();

        $this->authPost("/api/children/{$childId}/exercise-attempts", [
            'child_session_id' => $sessionId,
            'exercise_id' => $exerciseId,
            'exercise_option_id' => $correctOption->id,
        ], $token)->assertCreated();

        $stats = $this->authGet("/api/children/{$childId}/skill-stats", $token)->json();
        $reading = collect($stats)->firstWhere('skill_type', 'reading');

        $this->assertEquals(3, $reading['attempts_count']);
        $this->assertEquals(2, $reading['correct_count']);
        $this->assertGreaterThan(0, $reading['accuracy']);
        $this->assertNotNull($reading['last_practiced_at']);
    }
}