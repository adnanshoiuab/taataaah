<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $character
 * @property string $name
 * @property string|null $transliteration
 * @property string|null $audio_url
 * @property string|null $image_url
 * @property int $sort_order
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, LetterGroup> $letterGroups
 * @property-read \Illuminate\Database\Eloquent\Collection<int, VocabularyWord> $vocabularyWords
 */
class Letter extends BaseModel
{
    protected $fillable = [
        'character',
        'name',
        'transliteration',
        'audio_url',
        'image_url',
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
     * Get the groups this letter belongs to.
     */
    public function letterGroups(): BelongsToMany
    {
        return $this->belongsToMany(LetterGroup::class, 'letter_group_items')
            ->withPivot('sort_order')
            ->withTimestamps();
    }

    /**
     * Get the vocabulary words that start with this letter.
     */
    public function vocabularyWords(): HasMany
    {
        return $this->hasMany(VocabularyWord::class);
    }
}
