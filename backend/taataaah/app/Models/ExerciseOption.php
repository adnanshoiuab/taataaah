<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $exercise_id
 * @property string $text
 * @property string|null $image_url
 * @property bool $is_correct
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read Exercise $exercise
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ChildExerciseAttempt> $childExerciseAttempts
 */
class ExerciseOption extends BaseModel
{
    protected $fillable = [
        'exercise_id',
        'text',
        'image_url',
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
     * Get the parent exercise.
     */
    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }

    /**
     * Get the child attempts that selected this option.
     */
    public function childExerciseAttempts(): HasMany
    {
        return $this->hasMany(ChildExerciseAttempt::class);
    }
}
