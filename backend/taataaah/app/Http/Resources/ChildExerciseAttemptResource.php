<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChildExerciseAttemptResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'child_session_id' => $this->child_session_id,
            'exercise' => new ExerciseResource($this->whenLoaded('exercise')),
            'is_correct' => $this->is_correct,
            'time_taken_seconds' => $this->time_taken_seconds,
            'attempt_number' => $this->attempt_number,
            'created_at' => $this->created_at,
        ];
    }
}
