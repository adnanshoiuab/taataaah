<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class ExerciseDetailResource extends ExerciseResource
{
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'options' => ExerciseOptionResource::collection($this->whenLoaded('options')),
        ]);
    }
}
