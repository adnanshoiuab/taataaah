<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreSessionRequest;
use App\Http\Resources\ChildSessionResource;
use App\Models\Child;
use Illuminate\Http\JsonResponse;

class ChildSessionController extends Controller
{
    public function index(Child $child): JsonResponse
    {
        if ($child->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $sessions = $child->sessions()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20);

        return ChildSessionResource::collection($sessions)->response();
    }

    public function store(StoreSessionRequest $request, Child $child): JsonResponse
    {
        if ($child->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $session = $child->sessions()->create([
            'started_at' => $request->started_at ?? now(),
        ]);

        return response()->json(
            new ChildSessionResource($session),
            201
        );
    }
}