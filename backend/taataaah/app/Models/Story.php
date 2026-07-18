<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $title
 * @property string $content
 * @property string|null $image_url
 * @property string|null $audio_url
 * @property string $difficulty
 * @property int|null $reading_level
 * @property int $sort_order
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, StoryQuestion> $questions
 */
class Story extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'content',
        'image_url',
        'audio_url',
        'difficulty',
        'reading_level',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'reading_level' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the comprehension questions for this story.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(StoryQuestion::class);
    }
}
