<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoryQuestionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'question' => $this->question,
            'sort_order' => $this->sort_order,
            'answers' => StoryAnswerResource::collection($this->whenLoaded('answers')),
        ];
    }
}
