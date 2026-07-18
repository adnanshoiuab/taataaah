<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $child_id
 * @property string $recommendation_type
 * @property string $title
 * @property string $message
 * @property int|null $related_module_id
 * @property string $priority
 * @property bool $is_read
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read Child $child
 * @property-read LearningModule|null $learningModule
 */
class AiRecommendation extends BaseModel
{
    protected $fillable = [
        'child_id',
        'recommendation_type',
        'title',
        'message',
        'related_module_id',
        'priority',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    /**
     * Get the child this recommendation is for.
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    /**
     * Get the related learning module, if any.
     */
    public function learningModule(): BelongsTo
    {
        return $this->belongsTo(LearningModule::class, 'related_module_id');
    }
}
