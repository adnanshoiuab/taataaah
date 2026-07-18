<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $letter_group_id
 * @property int $letter_id
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read LetterGroup $letterGroup
 * @property-read Letter $letter
 */
class LetterGroupItem extends BaseModel
{
    protected $fillable = [
        'letter_group_id',
        'letter_id',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * Get the parent letter group.
     */
    public function letterGroup(): BelongsTo
    {
        return $this->belongsTo(LetterGroup::class);
    }

    /**
     * Get the letter in this group item.
     */
    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }
}
