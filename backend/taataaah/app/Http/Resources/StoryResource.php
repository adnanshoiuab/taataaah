<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => mb_substr($this->content, 0, 200),
            'image_url' => $this->image_url,
            'audio_url' => $this->audio_url,
            'difficulty' => $this->difficulty,
            'reading_level' => $this->reading_level,
            'sort_order' => $this->sort_order,
            'questions_count' => $this->whenCounted('questions'),
            'created_at' => $this->created_at,
        ];
    }
}
