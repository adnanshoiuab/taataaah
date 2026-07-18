<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AvatarResource;
use App\Models\Avatar;
use Illuminate\Http\JsonResponse;

class AvatarController extends Controller
{
    /**
     * GET /api/avatars
     */
    public function index(): JsonResponse
    {
        $avatars = Avatar::where('is_active', true)
            ->orderBy('name')
            ->get();

        return response()->json(
            AvatarResource::collection($avatars)
        );
    }
}
