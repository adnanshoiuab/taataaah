<?php

namespace Database\Factories;

use App\Models\ChildSession;
use App\Models\Child;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChildSessionFactory extends Factory
{
    protected $model = ChildSession::class;

    public function definition(): array
    {
        $startedAt = fake()->dateTimeBetween('-30 days', 'now');
        $endedAt = (clone $startedAt)->modify('+' . fake()->numberBetween(5, 60) . ' minutes');

        return [
            'child_id' => Child::factory(),
            'started_at' => $startedAt,
            'ended_at' => $endedAt,
            'duration_seconds' => $endedAt->getTimestamp() - $startedAt->getTimestamp(),
        ];
    }
}
