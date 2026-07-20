<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreStoryAttemptRequest;
use App\Http\Resources\ChildStoryAttemptResource;
use App\Models\Child;
use App\Models\ChildSession;
use App\Models\StoryAnswer;
use App\Models\StoryQuestion;
use Illuminate\Http\JsonResponse;

class ChildStoryAttemptController extends Controller
{
    /**
     * GET /api/children/{child}/story-attempts
     */
    public function index(Child $child): JsonResponse
    {
        if ($child->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $attempts = $child->storyAttempts()
            ->with('storyQuestion', 'storyAnswer')
            ->orderByDesc('created_at')
            ->paginate(20);

        return ChildStoryAttemptResource::collection($attempts)->response();
    }

    /**
     * POST /api/children/{child}/story-attempts
     */
    public function store(StoreStoryAttemptRequest $request, Child $child): JsonResponse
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

        $question = StoryQuestion::findOrFail($request->story_question_id);
        $answer = StoryAnswer::findOrFail($request->story_answer_id);

        // Validate question-belongs-to-story BEFORE answer-belongs-to-question,
        // so the more fundamental mismatch is reported first.
        if ($question->story_id !== $request->story_id) {
            return response()->json(['message' => 'Question does not belong to this story'], 422);
        }

        if ($answer->story_question_id !== $question->id) {
            return response()->json(['message' => 'Answer does not belong to this question'], 422);
        }

        // Get the next attempt number for this story by this child
        $attemptNumber = $child->storyAttempts()
            ->where('story_id', $request->story_id)
            ->count() + 1;

        $attempt = $child->storyAttempts()->create([
            'child_session_id' => $session->id,
            'story_id' => $request->story_id,
            'story_question_id' => $question->id,
            'story_answer_id' => $answer->id,
            'is_correct' => $answer->is_correct,
            'time_taken_seconds' => $request->time_taken_seconds,
            'attempt_number' => $attemptNumber,
        ]);

        return response()->json(
            new ChildStoryAttemptResource($attempt),
            201
        );
    }
}