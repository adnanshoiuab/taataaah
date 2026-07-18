<?php

namespace App\Models;

use App\Enums\SkillType;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $child_id
 * @property string $skill_type
 * @property int $score
 * @property int $attempts_count
 * @property int $correct_count
 * @property string|null $last_practiced_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read Child $child
 */
class ChildSkillStat extends BaseModel
{
    protected $fillable = [
        'child_id',
        'skill_type',
        'score',
        'attempts_count',
        'correct_count',
        'last_practiced_at',
    ];

    protected function casts(): array
    {
        return [
            'skill_type' => SkillType::class,
            'score' => 'integer',
            'attempts_count' => 'integer',
            'correct_count' => 'integer',
            'last_practiced_at' => 'datetime',
        ];
    }

    /**
     * Get the child this stat belongs to.
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }
}
