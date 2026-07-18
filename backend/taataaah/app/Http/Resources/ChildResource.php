<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChildResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'age' => $this->when(isset($this->date_of_birth), fn () => $this->date_of_birth->age),
            'gender' => $this->gender,
            'avatar' => new AvatarResource($this->whenLoaded('avatar')),
            'level' => $this->level,
            'total_points' => $this->total_points,
            'current_streak' => $this->current_streak,
            'best_streak' => $this->best_streak,
            'skill_stats' => ChildSkillStatResource::collection($this->whenLoaded('skillStats')),
            'created_at' => $this->created_at,
        ];
    }
}
