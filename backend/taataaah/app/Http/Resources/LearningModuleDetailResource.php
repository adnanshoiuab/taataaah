<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class LearningModuleDetailResource extends LearningModuleResource
{
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'exercise_categories' => ExerciseCategoryResource::collection($this->whenLoaded('exerciseCategories')),
        ]);
    }
}
