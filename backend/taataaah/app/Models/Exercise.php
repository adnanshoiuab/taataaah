<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $exercise_category_id
 * @property string $title
 * @property string|null $instruction
 * @property string $type
 * @property string $difficulty
 * @property array|null $content
 * @property int $sort_order
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read ExerciseCategory $exerciseCategory
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ExerciseOption> $options
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ChildExerciseAttempt> $childExerciseAttempts
 */
class Exercise extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'exercise_category_id',
        'title',
        'instruction',
        'type',
        'difficulty',
        'content',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the parent exercise category.
     */
    public function exerciseCategory(): BelongsTo
    {
        return $this->belongsTo(ExerciseCategory::class);
    }

    /**
     * Get the answer options for this exercise.
     */
    public function options(): HasMany
    {
        return $this->hasMany(ExerciseOption::class);
    }

    /**
     * Get the child attempts for this exercise.
     */
    public function childExerciseAttempts(): HasMany
    {
        return $this->hasMany(ChildExerciseAttempt::class);
    }
}
