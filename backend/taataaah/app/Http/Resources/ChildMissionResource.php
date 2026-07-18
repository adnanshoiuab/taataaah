<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChildMissionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'daily_mission_id' => $this->daily_mission_id,
            'mission_title' => $this->whenLoaded('dailyMission', fn () => $this->dailyMission->title),
            'mission_description' => $this->whenLoaded('dailyMission', fn () => $this->dailyMission->description),
            'mission_type' => $this->whenLoaded('dailyMission', fn () => $this->dailyMission->mission_type),
            'progress' => $this->progress,
            'is_completed' => $this->is_completed,
            'status' => $this->is_completed ? 'completed' : 'in_progress',
            'completed_at' => $this->completed_at,
            'reward_claimed' => $this->reward_claimed,
            'points_earned' => $this->when(
                $this->reward_claimed && $this->relationLoaded('dailyMission'),
                fn () => $this->dailyMission->reward_points
            ),
            'created_at' => $this->created_at,
        ];
    }
}
