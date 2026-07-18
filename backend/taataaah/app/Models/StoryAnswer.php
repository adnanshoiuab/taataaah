<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $story_question_id
 * @property string $text
 * @property bool $is_correct
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read StoryQuestion $storyQuestion
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ChildStoryAttempt> $childStoryAttempts
 */
class StoryAnswer extends BaseModel
{
    protected $fillable = [
        'story_question_id',
        'text',
        'is_correct',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Get the parent story question.
     */
    public function storyQuestion(): BelongsTo
    {
        return $this->belongsTo(StoryQuestion::class);
    }

    /**
     * Get the child attempts that selected this answer.
     */
    public function childStoryAttempts(): HasMany
    {
        return $this->hasMany(ChildStoryAttempt::class);
    }
}
