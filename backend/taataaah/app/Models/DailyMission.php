<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string $mission_type
 * @property int|null $related_module_id
 * @property int $target_count
 * @property int $reward_points
 * @property int $priority
 * @property string|null $valid_from
 * @property string|null $valid_until
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read LearningModule|null $learningModule
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ChildMission> $childMissions
 */
class DailyMission extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'mission_type',
        'related_module_id',
        'target_count',
        'reward_points',
        'priority',
        'valid_from',
        'valid_until',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'target_count' => 'integer',
            'reward_points' => 'integer',
            'priority' => 'integer',
            'valid_from' => 'date',
            'valid_until' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the related learning module, if any.
     */
    public function learningModule(): BelongsTo
    {
        return $this->belongsTo(LearningModule::class, 'related_module_id');
    }

    /**
     * Get the child missions for this daily mission.
     */
    public function childMissions(): HasMany
    {
        return $this->hasMany(ChildMission::class);
    }
}
