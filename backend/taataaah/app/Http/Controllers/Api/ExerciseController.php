<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExerciseDetailResource;
use App\Http\Resources\ExerciseResource;
use App\Models\Exercise;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    /**
     * GET /api/exercises
     */
    public function index(Request $request): JsonResponse
    {
        $query = Exercise::where('is_active', true)
            ->with('exerciseCategory');

        if ($request->has('category_id')) {
            $query->where('exercise_category_id', $request->category_id);
        }

        if ($request->has('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $exercises = $query->orderByDesc('created_at')->paginate(20);

        return response()->json(
            ExerciseResource::collection($exercises)
        );
    }

    /**
     * GET /api/exercises/{exercise}
     */
    public function show(Exercise $exercise): JsonResponse
    {
        $exercise->load('exerciseCategory', 'options');

        return response()->json(
            new ExerciseDetailResource($exercise)
        );
    }
}
