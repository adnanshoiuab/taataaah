<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AiRecommendationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'recommendation_type' => $this->recommendation_type,
            'title' => $this->title,
            'message' => $this->message,
            'related_module_id' => $this->related_module_id,
            'priority' => $this->priority,
            'is_read' => $this->is_read,
            'created_at' => $this->created_at,
        ];
    }
}
