<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ChildSkillStatResource;
use App\Models\Child;
use Illuminate\Http\JsonResponse;

class ChildSkillStatController extends Controller
{
    /**
     * GET /api/children/{child}/skill-stats
     */
    public function index(Child $child): JsonResponse
    {
        if ($child->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $stats = $child->skillStats()->get();

        return response()->json(
            ChildSkillStatResource::collection($stats)
        );
    }
}
