<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $date_of_birth
 * @property string $gender
 * @property int|null $avatar_id
 * @property int $level
 * @property int $total_points
 * @property int $current_streak
 * @property int $best_streak
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read User $user
 * @property-read Avatar|null $avatar
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ChildSession> $sessions
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ChildExerciseAttempt> $exerciseAttempts
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ChildStoryAttempt> $storyAttempts
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ChildSkillStat> $skillStats
 * @property-read \Illuminate\Database\Eloquent\Collection<int, AiRecommendation> $aiRecommendations
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ChildMission> $missions
 */
class Child extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'date_of_birth',
        'gender',
        'avatar_id',
        'level',
        'total_points',
        'current_streak',
        'best_streak',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'level' => 'integer',
            'total_points' => 'integer',
            'current_streak' => 'integer',
            'best_streak' => 'integer',
        ];
    }

    /**
     * Get the parent user that owns this child.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the avatar selected by this child.
     */
    public function avatar(): BelongsTo
    {
        return $this->belongsTo(Avatar::class);
    }

    /**
     * Get the learning sessions for this child.
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(ChildSession::class);
    }

    /**
     * Get the exercise attempts made by this child.
     */
    public function exerciseAttempts(): HasMany
    {
        return $this->hasMany(ChildExerciseAttempt::class);
    }

    /**
     * Get the story question attempts made by this child.
     */
    public function storyAttempts(): HasMany
    {
        return $this->hasMany(ChildStoryAttempt::class);
    }

    /**
     * Get the skill statistics for this child.
     */
    public function skillStats(): HasMany
    {
        return $this->hasMany(ChildSkillStat::class);
    }

    /**
     * Get the AI recommendations for this child.
     */
    public function aiRecommendations(): HasMany
    {
        return $this->hasMany(AiRecommendation::class);
    }

    /**
     * Get the missions assigned to this child.
     */
    public function missions(): HasMany
    {
        return $this->hasMany(ChildMission::class);
    }
}
