<?php

namespace App\Http\Controllers\Api;

use App\Enums\SkillType;
use App\Http\Controllers\Controller;
use App\Http\Resources\ChildResource;
use App\Http\Requests\Api\StoreChildRequest;
use App\Http\Requests\Api\UpdateChildRequest;
use App\Models\Child;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChildController extends Controller
{
    /**
     * GET /api/children
     */
    public function index(Request $request): JsonResponse
    {
        $children = $request->user()
            ->children()
            ->with('avatar')
            ->get();

        return response()->json(
            ChildResource::collection($children)
        );
    }

    /**
     * POST /api/children
     */
    public function store(StoreChildRequest $request): JsonResponse
    {
        $child = $request->user()->children()->create([
            'name' => $request->name,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'avatar_id' => $request->avatar_id,
            'level' => $request->level ?? 1,
        ]);

        $skillTypes = [
            SkillType::Reading,
            SkillType::Writing,
            SkillType::Listening,
            SkillType::PhoneticAwareness,
        ];

        foreach ($skillTypes as $type) {
            $child->skillStats()->create([
                'skill_type' => $type,
                'score' => 0,
                'attempts_count' => 0,
                'correct_count' => 0,
            ]);
        }

        return response()->json(
            new ChildResource($child->load('avatar', 'skillStats')),
            201
        );
    }

    /**
     * GET /api/children/{child}
     */
    public function show(Child $child): JsonResponse
    {
        if ($child->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json(
            new ChildResource($child->load('avatar', 'skillStats'))
        );
    }

    /**
     * PUT/PATCH /api/children/{child}
     */
    public function update(UpdateChildRequest $request, Child $child): JsonResponse
    {
        if ($child->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $child->update($request->validated());

        return response()->json(
            new ChildResource($child->load('avatar'))
        );
    }

    /**
     * DELETE /api/children/{child}
     */
    public function destroy(Child $child): JsonResponse
    {
        if ($child->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $child->delete();

        return response()->json(['message' => 'Child deleted']);
    }
}
