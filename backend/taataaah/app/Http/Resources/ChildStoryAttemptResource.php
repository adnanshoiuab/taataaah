<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChildStoryAttemptResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'child_session_id' => $this->child_session_id,
            'story_id' => $this->story_id,
            'question' => $this->whenLoaded('storyQuestion', fn () => $this->storyQuestion->question),
            'selected_answer' => $this->whenLoaded('storyAnswer', fn () => [
                'id' => $this->storyAnswer->id,
                'text' => $this->storyAnswer->text,
            ]),
            'is_correct' => $this->is_correct,
            'time_taken_seconds' => $this->time_taken_seconds,
            'attempt_number' => $this->attempt_number,
            'created_at' => $this->created_at,
        ];
    }
}
