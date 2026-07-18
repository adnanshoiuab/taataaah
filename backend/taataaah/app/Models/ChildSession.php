<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $child_id
 * @property string $started_at
 * @property string|null $ended_at
 * @property int|null $duration_seconds
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read Child $child
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ChildExerciseAttempt> $exerciseAttempts
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ChildStoryAttempt> $storyAttempts
 */
class ChildSession extends BaseModel
{
    protected $fillable = [
        'child_id',
        'started_at',
        'ended_at',
        'duration_seconds',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'duration_seconds' => 'integer',
        ];
    }

    /**
     * Get the child that owns this session.
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    /**
     * Get the exercise attempts made during this session.
     */
    public function exerciseAttempts(): HasMany
    {
        return $this->hasMany(ChildExerciseAttempt::class);
    }

    /**
     * Get the story attempts made during this session.
     */
    public function storyAttempts(): HasMany
    {
        return $this->hasMany(ChildStoryAttempt::class);
    }
}
