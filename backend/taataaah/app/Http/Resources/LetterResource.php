<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LetterResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'character' => $this->character,
            'transliteration' => $this->transliteration,
            'audio_url' => $this->audio_url,
            'image_url' => $this->image_url,
            'sort_order' => $this->sort_order,
        ];
    }
}
