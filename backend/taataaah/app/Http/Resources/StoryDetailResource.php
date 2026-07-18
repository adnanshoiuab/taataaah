<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class StoryDetailResource extends StoryResource
{
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'content' => $this->content,
            'questions' => StoryQuestionResource::collection($this->whenLoaded('questions')),
        ]);
    }
}
