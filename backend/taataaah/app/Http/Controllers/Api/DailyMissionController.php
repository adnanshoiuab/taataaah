<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CompleteMissionRequest;
use App\Http\Resources\ChildMissionResource;
use App\Http\Resources\DailyMissionResource;
use App\Models\Child;
use App\Models\ChildMission;
use App\Models\DailyMission;
use Illuminate\Http\JsonResponse;

class DailyMissionController extends Controller
{
    /**
     * GET /api/children/{child}/missions
     */
    public function index(Child $child): JsonResponse
    {
        if ($child->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $missions = $child->missions()
            ->with('dailyMission')
            ->orderByDesc('created_at')
            ->paginate(20);

        // NOTE: if `mission_title` / `mission_description` still come back null
        // after this fix, the remaining bug is inside ChildMissionResource - it's
        // likely not reading from the loaded `dailyMission` relation. Share that
        // resource file if DailyMissionTest failures persist after this change.
        return ChildMissionResource::collection($missions)->response();
    }

    /**
     * GET /api/children/{child}/missions/today
     */
    public function today(Child $child): JsonResponse
    {
        if ($child->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $today = now()->toDateString();

        $missions = DailyMission::where('is_active', true)
            ->where('valid_from', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', $today);
            })
            ->orderByDesc('priority')
            ->get();

        $completedMissionIds = $child->missions()
            ->where('is_completed', true)
            ->whereDate('updated_at', $today)
            ->pluck('daily_mission_id')
            ->toArray();

        return response()->json([
            'missions' => DailyMissionResource::collection($missions),
            'completed_mission_ids' => $completedMissionIds,
        ]);
    }

    /**
     * POST /api/missions/{mission}/complete
     */
    public function complete(CompleteMissionRequest $request, DailyMission $mission): JsonResponse
    {
        $child = auth()->user()->children()->first();

        if (!$child) {
            return response()->json(['message' => 'No child found'], 404);
        }

        $existing = ChildMission::where('child_id', $child->id)
            ->where('daily_mission_id', $mission->id)
            ->where('is_completed', true)
            ->exists();

        if ($existing) {
            return response()->json(['message' => 'Mission already completed'], 409);
        }

        $childMission = ChildMission::updateOrCreate(
            [
                'child_id' => $child->id,
                'daily_mission_id' => $mission->id,
            ],
            [
                'is_completed' => true,
                'completed_at' => now(),
                'reward_claimed' => true,
                'progress' => $mission->target_count,
            ]
        );

        $child->increment('total_points', $mission->reward_points);

        return response()->json(
            new ChildMissionResource($childMission->load('dailyMission'))
        );
    }
}