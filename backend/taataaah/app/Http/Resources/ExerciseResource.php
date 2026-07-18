<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExerciseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'instruction' => $this->instruction,
            'difficulty' => $this->difficulty,
            'type' => $this->type,
            'content' => $this->content,
            'sort_order' => $this->sort_order,
            'exercise_category_id' => $this->exercise_category_id,
            'exercise_category' => new ExerciseCategoryResource($this->whenLoaded('exerciseCategory')),
            'created_at' => $this->created_at,
        ];
    }
}
