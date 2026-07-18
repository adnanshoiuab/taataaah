<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $icon
 * @property int $sort_order
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ExerciseCategory> $exerciseCategories
 * @property-read \Illuminate\Database\Eloquent\Collection<int, AiRecommendation> $aiRecommendations
 * @property-read \Illuminate\Database\Eloquent\Collection<int, DailyMission> $dailyMissions
 */
class LearningModule extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the exercise categories in this module.
     */
    public function exerciseCategories(): HasMany
    {
        return $this->hasMany(ExerciseCategory::class);
    }

    /**
     * Get the AI recommendations linked to this module.
     */
    public function aiRecommendations(): HasMany
    {
        return $this->hasMany(AiRecommendation::class, 'related_module_id');
    }

    /**
     * Get the daily missions linked to this module.
     */
    public function dailyMissions(): HasMany
    {
        return $this->hasMany(DailyMission::class, 'related_module_id');
    }
}
