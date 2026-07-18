<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChildSkillStatResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'skill_type' => $this->skill_type,
            'score' => $this->score,
            'attempts_count' => $this->attempts_count,
            'correct_count' => $this->correct_count,
            'accuracy' => $this->attempts_count > 0
                ? round(($this->correct_count / $this->attempts_count) * 100, 1)
                : 0,
            'last_practiced_at' => $this->last_practiced_at,
        ];
    }
}
