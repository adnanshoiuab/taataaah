<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $story_id
 * @property string $question
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read Story $story
 * @property-read \Illuminate\Database\Eloquent\Collection<int, StoryAnswer> $answers
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ChildStoryAttempt> $childStoryAttempts
 */
class StoryQuestion extends BaseModel
{
    protected $fillable = [
        'story_id',
        'question',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * Get the parent story.
     */
    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    /**
     * Get the answer options for this question.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(StoryAnswer::class);
    }

    /**
     * Get the child attempts for this question.
     */
    public function childStoryAttempts(): HasMany
    {
        return $this->hasMany(ChildStoryAttempt::class);
    }
}
