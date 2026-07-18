<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VocabularyWordResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'word' => $this->word,
            'translation' => $this->translation,
            'audio_url' => $this->audio_url,
            'image_url' => $this->image_url,
            'difficulty' => $this->difficulty,
            'letter_id' => $this->letter_id,
        ];
    }
}
