<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExerciseCategoryResource;
use App\Models\ExerciseCategory;
use Illuminate\Http\JsonResponse;

class ExerciseCategoryController extends Controller
{
    /**
     * GET /api/exercise-categories
     */
    public function index(): JsonResponse
    {
        $categories = ExerciseCategory::where('is_active', true)
            ->withCount('exercises')
            ->orderBy('sort_order')
            ->get();

        return response()->json(
            ExerciseCategoryResource::collection($categories)
        );
    }
}
