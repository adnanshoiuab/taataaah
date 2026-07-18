<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LearningModuleDetailResource;
use App\Http\Resources\LearningModuleResource;
use App\Models\LearningModule;
use Illuminate\Http\JsonResponse;

class LearningModuleController extends Controller
{
    /**
     * GET /api/learning-modules
     */
    public function index(): JsonResponse
    {
        $modules = LearningModule::where('is_active', true)
            ->withCount('exerciseCategories')
            ->orderBy('sort_order')
            ->get();

        return response()->json(
            LearningModuleResource::collection($modules)
        );
    }

    /**
     * GET /api/learning-modules/{module}
     */
    public function show(LearningModule $module): JsonResponse
    {
        $module->load([
            'exerciseCategories' => fn ($q) => $q->where('is_active', true),
        ]);

        return response()->json(
            new LearningModuleDetailResource($module)
        );
    }
}
