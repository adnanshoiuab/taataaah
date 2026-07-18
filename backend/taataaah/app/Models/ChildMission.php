<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $child_id
 * @property int $daily_mission_id
 * @property int $progress
 * @property bool $is_completed
 * @property string|null $completed_at
 * @property bool $reward_claimed
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read Child $child
 * @property-read DailyMission $dailyMission
 */
class ChildMission extends BaseModel
{
    protected $fillable = [
        'child_id',
        'daily_mission_id',
        'progress',
        'is_completed',
        'completed_at',
        'reward_claimed',
    ];

    protected function casts(): array
    {
        return [
            'progress' => 'integer',
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
            'reward_claimed' => 'boolean',
        ];
    }

    /**
     * Get the child this mission belongs to.
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    /**
     * Get the daily mission definition.
     */
    public function dailyMission(): BelongsTo
    {
        return $this->belongsTo(DailyMission::class);
    }
}
