<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ChildStoryAttemptTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(): User
    {
        return User::create([
            'name' => 'Test Parent',
            'email' => 'parent@test.com',
            'password' => Hash::make('password123'),
        ]);
    }

    private function createChild(int $userId): int
    {
        return DB::table('children')->insertGetId([
            'user_id' => $userId,
            'name' => 'Test Child',
            'date_of_birth' => Carbon::now()->subYears(5)->toDateString(),
            'gender' => 'female',
            'level' => 1,
            'total_points' => 0,
            'current_streak' => 0,
            'best_streak' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createSession(int $childId): int
    {
        return DB::table('child_sessions')->insertGetId([
            'child_id' => $childId,
            'started_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createStory(): int
    {
        return DB::table('stories')->insertGetId([
            'title' => 'The Little Fox',
            'content' => 'Once upon a time there was a little fox.',
            'difficulty' => 'easy',
            'reading_level' => 1,
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createStoryQuestion(int $storyId, string $questionText = 'What animal is the story about?'): int
    {
        return DB::table('story_questions')->insertGetId([
            'story_id' => $storyId,
            'question' => $questionText,
            'sort_order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createStoryAnswer(int $questionId, string $text, bool $isCorrect): int
    {
        return DB::table('story_answers')->insertGetId([
            'story_question_id' => $questionId,
            'text' => $text,
            'is_correct' => $isCorrect,
            'sort_order' => $isCorrect ? 1 : 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createStoryAttempt(array $overrides): int
    {
        return DB::table('child_story_attempts')->insertGetId(array_merge([
            'is_correct' => true,
            'attempt_number' => 1,
            'time_taken_seconds' => 10,
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));
    }

    public function test_can_list_story_attempts(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $sessionId = $this->createSession($childId);
        $storyId = $this->createStory();
        $questionId = $this->createStoryQuestion($storyId);
        $answerId = $this->createStoryAnswer($questionId, 'Fox', true);

        for ($i = 1; $i <= 3; $i++) {
            $this->createStoryAttempt([
                'child_id' => $childId,
                'child_session_id' => $sessionId,
                'story_id' => $storyId,
                'story_question_id' => $questionId,
                'story_answer_id' => $answerId,
                'attempt_number' => $i,
            ]);
        }

        $response = $this->actingAs($user, 'sanctum')
            ->getJson("/api/children/{$childId}/story-attempts");

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_can_submit_correct_story_attempt(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $sessionId = $this->createSession($childId);
        $storyId = $this->createStory();
        $questionId = $this->createStoryQuestion($storyId);
        $correctAnswerId = $this->createStoryAnswer($questionId, 'Fox', true);
        $this->createStoryAnswer($questionId, 'Dog', false);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/children/{$childId}/story-attempts", [
                'child_session_id' => $sessionId,
                'story_id' => $storyId,
                'story_question_id' => $questionId,
                'story_answer_id' => $correctAnswerId,
                'time_taken_seconds' => 8,
            ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['is_correct' => true])
            ->assertJsonFragment(['attempt_number' => 1]);
    }

    public function test_can_submit_incorrect_story_attempt(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $sessionId = $this->createSession($childId);
        $storyId = $this->createStory();
        $questionId = $this->createStoryQuestion($storyId);
        $this->createStoryAnswer($questionId, 'Fox', true);
        $wrongAnswerId = $this->createStoryAnswer($questionId, 'Dog', false);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/children/{$childId}/story-attempts", [
                'child_session_id' => $sessionId,
                'story_id' => $storyId,
                'story_question_id' => $questionId,
                'story_answer_id' => $wrongAnswerId,
                'time_taken_seconds' => 12,
            ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['is_correct' => false]);
    }

    public function test_cannot_submit_with_wrong_question(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $sessionId = $this->createSession($childId);
        $storyId = $this->createStory();
        $questionId = $this->createStoryQuestion($storyId);
        $answerId = $this->createStoryAnswer($questionId, 'Fox', true);

        $otherStoryId = DB::table('stories')->insertGetId([
            'title' => 'Other Story',
            'content' => 'Another story.',
            'difficulty' => 'easy',
            'sort_order' => 2,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $otherQuestionId = $this->createStoryQuestion($otherStoryId, 'Different question?');

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/children/{$childId}/story-attempts", [
                'child_session_id' => $sessionId,
                'story_id' => $storyId,
                'story_question_id' => $otherQuestionId,
                'story_answer_id' => $answerId,
            ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['message' => 'Question does not belong to this story']);
    }

    public function test_cannot_submit_with_wrong_answer(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $sessionId = $this->createSession($childId);
        $storyId = $this->createStory();
        $questionId = $this->createStoryQuestion($storyId);

        $otherQuestionId = $this->createStoryQuestion($storyId, 'Another question?');
        $wrongAnswerId = $this->createStoryAnswer($otherQuestionId, 'Different answer', true);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/children/{$childId}/story-attempts", [
                'child_session_id' => $sessionId,
                'story_id' => $storyId,
                'story_question_id' => $questionId,
                'story_answer_id' => $wrongAnswerId,
            ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['message' => 'Answer does not belong to this question']);
    }

    public function test_unauthenticated_user_cannot_list_attempts(): void
    {
        $response = $this->getJson('/api/children/1/story-attempts');

        $response->assertStatus(401);
    }

    public function test_unauthenticated_user_cannot_submit_attempt(): void
    {
        $response = $this->postJson('/api/children/1/story-attempts', [
            'child_session_id' => 1,
            'story_id' => 1,
            'story_question_id' => 1,
            'story_answer_id' => 1,
        ]);

        $response->assertStatus(401);
    }

    public function test_story_attempt_includes_related_data(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $sessionId = $this->createSession($childId);
        $storyId = $this->createStory();
        $questionId = $this->createStoryQuestion($storyId, 'What color is the sky?');
        $answerId = $this->createStoryAnswer($questionId, 'Blue', true);

        $this->createStoryAttempt([
            'child_id' => $childId,
            'child_session_id' => $sessionId,
            'story_id' => $storyId,
            'story_question_id' => $questionId,
            'story_answer_id' => $answerId,
            'is_correct' => true,
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson("/api/children/{$childId}/story-attempts");

        $response->assertStatus(200)
            ->assertJsonPath('data.0.question', 'What color is the sky?')
            ->assertJsonPath('data.0.selected_answer.text', 'Blue')
            ->assertJsonPath('data.0.selected_answer.id', $answerId);
    }
}
