<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $child_id
 * @property int $child_session_id
 * @property int $story_id
 * @property int $story_question_id
 * @property int $story_answer_id
 * @property bool $is_correct
 * @property int|null $time_taken_seconds
 * @property int $attempt_number
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read Child $child
 * @property-read ChildSession $childSession
 * @property-read Story $story
 * @property-read StoryQuestion $storyQuestion
 * @property-read StoryAnswer $storyAnswer
 */
class ChildStoryAttempt extends BaseModel
{
    protected $fillable = [
        'child_id',
        'child_session_id',
        'story_id',
        'story_question_id',
        'story_answer_id',
        'is_correct',
        'time_taken_seconds',
        'attempt_number',
    ];

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
            'time_taken_seconds' => 'integer',
            'attempt_number' => 'integer',
        ];
    }

    /**
     * Get the child that made this attempt.
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    /**
     * Get the session this attempt belongs to.
     */
    public function childSession(): BelongsTo
    {
        return $this->belongsTo(ChildSession::class);
    }

    /**
     * Get the story that was attempted.
     */
    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    /**
     * Get the story question that was attempted.
     */
    public function storyQuestion(): BelongsTo
    {
        return $this->belongsTo(StoryQuestion::class);
    }

    /**
     * Get the answer the child selected.
     */
    public function storyAnswer(): BelongsTo
    {
        return $this->belongsTo(StoryAnswer::class);
    }
}
