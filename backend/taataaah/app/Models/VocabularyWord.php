<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $letter_id
 * @property string $word
 * @property string $translation
 * @property string|null $image_url
 * @property string|null $audio_url
 * @property string $difficulty
 * @property int $sort_order
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read Letter $letter
 */
class VocabularyWord extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'letter_id',
        'word',
        'translation',
        'image_url',
        'audio_url',
        'difficulty',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the letter this word is associated with.
     */
    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }
}
