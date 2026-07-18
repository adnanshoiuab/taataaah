<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ChildExerciseAttemptTest extends TestCase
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
            'gender' => 'male',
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

    private function createExerciseChain(): array
    {
        $moduleId = DB::table('learning_modules')->insertGetId([
            'name' => 'Test Module',
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $categoryId = DB::table('exercise_categories')->insertGetId([
            'learning_module_id' => $moduleId,
            'name' => 'Test Category',
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $exerciseId = DB::table('exercises')->insertGetId([
            'exercise_category_id' => $categoryId,
            'title' => 'Test Exercise',
            'type' => 'multiple_choice',
            'difficulty' => 'easy',
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return ['module_id' => $moduleId, 'category_id' => $categoryId, 'exercise_id' => $exerciseId];
    }

    private function createExerciseOptions(int $exerciseId): array
    {
        $correctId = DB::table('exercise_options')->insertGetId([
            'exercise_id' => $exerciseId,
            'text' => 'Correct Answer',
            'is_correct' => true,
            'sort_order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $wrongId = DB::table('exercise_options')->insertGetId([
            'exercise_id' => $exerciseId,
            'text' => 'Wrong Answer',
            'is_correct' => false,
            'sort_order' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return ['correct_id' => $correctId, 'wrong_id' => $wrongId];
    }

    private function createSkillStat(int $childId): void
    {
        DB::table('child_skill_stats')->insert([
            'child_id' => $childId,
            'skill_type' => 'reading',
            'score' => 0,
            'attempts_count' => 0,
            'correct_count' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_can_submit_correct_exercise_attempt(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $sessionId = $this->createSession($childId);
        $exercise = $this->createExerciseChain();
        $options = $this->createExerciseOptions($exercise['exercise_id']);
        $this->createSkillStat($childId);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/children/{$childId}/exercise-attempts", [
                'child_session_id' => $sessionId,
                'exercise_id' => $exercise['exercise_id'],
                'exercise_option_id' => $options['correct_id'],
                'time_taken_seconds' => 15,
            ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['is_correct' => true])
            ->assertJsonFragment(['attempt_number' => 1]);

        $childData = DB::table('children')->where('id', $childId)->first();
        $this->assertGreaterThan(0, $childData->total_points);

        $stat = DB::table('child_skill_stats')
            ->where('child_id', $childId)
            ->where('skill_type', 'reading')
            ->first();
        $this->assertEquals(1, $stat->attempts_count);
        $this->assertEquals(1, $stat->correct_count);
        $this->assertEquals(100, $stat->score);
    }

    public function test_can_submit_incorrect_exercise_attempt(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $sessionId = $this->createSession($childId);
        $exercise = $this->createExerciseChain();
        $options = $this->createExerciseOptions($exercise['exercise_id']);
        $this->createSkillStat($childId);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/children/{$childId}/exercise-attempts", [
                'child_session_id' => $sessionId,
                'exercise_id' => $exercise['exercise_id'],
                'exercise_option_id' => $options['wrong_id'],
                'time_taken_seconds' => 20,
            ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['is_correct' => false]);

        $childData = DB::table('children')->where('id', $childId)->first();
        $this->assertEquals(0, $childData->total_points);

        $stat = DB::table('child_skill_stats')
            ->where('child_id', $childId)
            ->where('skill_type', 'reading')
            ->first();
        $this->assertEquals(1, $stat->attempts_count);
        $this->assertEquals(0, $stat->correct_count);
        $this->assertEquals(0, $stat->score);
    }

    public function test_cannot_submit_attempt_with_wrong_option(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $sessionId = $this->createSession($childId);
        $exercise = $this->createExerciseChain();

        $otherExerciseId = DB::table('exercises')->insertGetId([
            'exercise_category_id' => $exercise['category_id'],
            'title' => 'Other Exercise',
            'type' => 'multiple_choice',
            'difficulty' => 'easy',
            'sort_order' => 2,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $wrongOptionId = DB::table('exercise_options')->insertGetId([
            'exercise_id' => $otherExerciseId,
            'text' => 'Option for other exercise',
            'is_correct' => true,
            'sort_order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/children/{$childId}/exercise-attempts", [
                'child_session_id' => $sessionId,
                'exercise_id' => $exercise['exercise_id'],
                'exercise_option_id' => $wrongOptionId,
            ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['message' => 'Option does not belong to this exercise']);
    }

    public function test_cannot_submit_attempt_for_other_childs_session(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $otherChildId = $this->createChild($user->id);
        $otherSessionId = $this->createSession($otherChildId);
        $exercise = $this->createExerciseChain();
        $options = $this->createExerciseOptions($exercise['exercise_id']);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/children/{$childId}/exercise-attempts", [
                'child_session_id' => $otherSessionId,
                'exercise_id' => $exercise['exercise_id'],
                'exercise_option_id' => $options['correct_id'],
            ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['message' => 'Session not found or does not belong to this child']);
    }

    public function test_cannot_submit_attempt_without_required_fields(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/children/{$childId}/exercise-attempts", []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['child_session_id', 'exercise_id', 'exercise_option_id']);
    }

    public function test_unauthenticated_user_cannot_submit_attempt(): void
    {
        $response = $this->postJson('/api/children/1/exercise-attempts', [
            'child_session_id' => 1,
            'exercise_id' => 1,
            'exercise_option_id' => 1,
        ]);

        $response->assertStatus(401);
    }

    public function test_attempt_number_increments(): void
    {
        $user = $this->createUser();
        $childId = $this->createChild($user->id);
        $sessionId = $this->createSession($childId);
        $exercise = $this->createExerciseChain();
        $options = $this->createExerciseOptions($exercise['exercise_id']);
        $this->createSkillStat($childId);

        $response1 = $this->actingAs($user, 'sanctum')
            ->postJson("/api/children/{$childId}/exercise-attempts", [
                'child_session_id' => $sessionId,
                'exercise_id' => $exercise['exercise_id'],
                'exercise_option_id' => $options['correct_id'],
            ]);

        $response1->assertStatus(201)
            ->assertJsonFragment(['attempt_number' => 1]);

        $response2 = $this->actingAs($user, 'sanctum')
            ->postJson("/api/children/{$childId}/exercise-attempts", [
                'child_session_id' => $sessionId,
                'exercise_id' => $exercise['exercise_id'],
                'exercise_option_id' => $options['wrong_id'],
            ]);

        $response2->assertStatus(201)
            ->assertJsonFragment(['attempt_number' => 2]);
    }
}
