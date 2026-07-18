<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $child_id
 * @property int $child_session_id
 * @property int $exercise_id
 * @property int $exercise_option_id
 * @property bool $is_correct
 * @property int|null $time_taken_seconds
 * @property int $attempt_number
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read Child $child
 * @property-read ChildSession $childSession
 * @property-read Exercise $exercise
 * @property-read ExerciseOption $exerciseOption
 */
class ChildExerciseAttempt extends BaseModel
{
    protected $fillable = [
        'child_id',
        'child_session_id',
        'exercise_id',
        'exercise_option_id',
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
     * Get the exercise that was attempted.
     */
    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }

    /**
     * Get the option the child selected.
     */
    public function exerciseOption(): BelongsTo
    {
        return $this->belongsTo(ExerciseOption::class);
    }
}
