<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LetterGroupResource;
use App\Models\LetterGroup;
use Illuminate\Http\JsonResponse;

class LetterGroupController extends Controller
{
    /**
     * GET /api/letter-groups
     */
    public function index(): JsonResponse
    {
        $groups = LetterGroup::where('is_active', true)
            ->with(['letters' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->orderBy('name')
            ->get();

        return response()->json(
            LetterGroupResource::collection($groups)
        );
    }
}
