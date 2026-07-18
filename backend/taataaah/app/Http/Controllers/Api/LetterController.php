<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LetterResource;
use App\Models\Letter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LetterController extends Controller
{
    /**
     * GET /api/letters
     */
    public function index(Request $request): JsonResponse
    {
        $query = Letter::where('is_active', true);

        if ($request->has('group_id')) {
            $query->whereHas('letterGroups', fn ($q) => $q->where('letter_groups.id', $request->group_id));
        }

        $letters = $query->orderBy('sort_order')->get();

        return response()->json(
            LetterResource::collection($letters)
        );
    }
}
