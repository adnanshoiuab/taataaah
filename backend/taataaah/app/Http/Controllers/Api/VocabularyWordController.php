<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VocabularyWordResource;
use App\Models\VocabularyWord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VocabularyWordController extends Controller
{
    /**
     * GET /api/vocabulary-words
     */
    public function index(Request $request): JsonResponse
    {
        $query = VocabularyWord::where('is_active', true);

        if ($request->has('letter_id')) {
            $query->where('letter_id', $request->letter_id);
        }

        if ($request->has('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        $words = $query->orderBy('word')->paginate(50);

        return response()->json(
            VocabularyWordResource::collection($words)
        );
    }
}
