<?php

namespace App\Http\Controllers\Api;

use App\Enums\SkillType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreExerciseAttemptRequest;
use App\Http\Resources\ChildExerciseAttemptResource;
use App\Models\Child;
use App\Models\ChildSession;
use App\Models\Exercise;
use App\Models\ExerciseOption;
use Illuminate\Http\JsonResponse;

class ChildExerciseAttemptController extends Controller
{
    /**
     * POST /api/children/{child}/exercise-attempts
     */
    public function store(StoreExerciseAttemptRequest $request, Child $child): JsonResponse
    {
        if ($child->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $session = ChildSession::where('id', $request->child_session_id)
            ->where('child_id', $child->id)
            ->first();

        if (!$session) {
            return response()->json(['message' => 'Session not found or does not belong to this child'], 422);
        }

        $exercise = Exercise::findOrFail($request->exercise_id);
        $selectedOption = ExerciseOption::findOrFail($request->exercise_option_id);

        if ($selectedOption->exercise_id !== $exercise->id) {
            return response()->json(['message' => 'Option does not belong to this exercise'], 422);
        }

        $isCorrect = $selectedOption->is_correct;

        // Get the next attempt number for this exercise by this child
        $attemptNumber = $child->exerciseAttempts()
            ->where('exercise_id', $exercise->id)
            ->count() + 1;

        $attempt = $child->exerciseAttempts()->create([
            'child_session_id' => $session->id,
            'exercise_id' => $exercise->id,
            'exercise_option_id' => $selectedOption->id,
            'is_correct' => $isCorrect,
            'time_taken_seconds' => $request->time_taken_seconds,
            'attempt_number' => $attemptNumber,
        ]);

        // Update skill stats
        $this->updateSkillStats($child, $exercise, $isCorrect);

        // Award points on a correct attempt.
        // TODO: confirm the actual points column on `exercises` — `points_reward`
        // is a guess based on naming convention. Swap it for the real column name,
        // or a flat constant, once you check the migration.
        if ($isCorrect) {
            $points = $exercise->points_reward ?? 10;
            $child->increment('total_points', $points);
        }

        return response()->json(
            new ChildExerciseAttemptResource($attempt->load('exercise')),
            201
        );
    }

    private function updateSkillStats(Child $child, Exercise $exercise, bool $isCorrect): void
    {
        // TODO: this still always updates "Reading" regardless of the exercise's
        // actual type/category. Replace the line below with a real mapping once
        // you confirm which field on Exercise carries the skill type, e.g.:
        //
        // $skillType = match ($exercise->type) {
        //     'listening'          => SkillType::Listening,
        //     'writing'            => SkillType::Writing,
        //     'phonetic_awareness' => SkillType::PhoneticAwareness,
        //     default              => SkillType::Reading,
        // };
        $skillType = SkillType::Reading;

        $stat = $child->skillStats()
            ->where('skill_type', $skillType)
            ->first();

        if ($stat) {
            $stat->increment('attempts_count');
            if ($isCorrect) {
                $stat->increment('correct_count');
            }
            $stat->score = $stat->attempts_count > 0
                ? (int) round(($stat->correct_count / $stat->attempts_count) * 100)
                : 0;
            $stat->last_practiced_at = now();
            $stat->save();
        }
    }
}