<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StoryDetailResource;
use App\Http\Resources\StoryResource;
use App\Models\Story;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    /**
     * GET /api/stories
     */
    public function index(Request $request): JsonResponse
    {
        $query = Story::where('is_active', true)
            ->withCount('questions');

        if ($request->has('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        if ($request->has('reading_level')) {
            $query->where('reading_level', $request->reading_level);
        }

        $stories = $query->orderByDesc('created_at')->paginate(20);

        return response()->json(
            StoryResource::collection($stories)
        );
    }

    /**
     * GET /api/stories/{story}
     */
    public function show(Story $story): JsonResponse
    {
        $story->load(['questions' => fn ($q) => $q->orderBy('sort_order'), 'questions.answers']);

        return response()->json(
            new StoryDetailResource($story)
        );
    }
}
