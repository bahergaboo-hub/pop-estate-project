<?php

namespace Database\Factories;

use App\Models\Lead;
use App\Models\LeadTask;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeadTask>
 */
class LeadTaskFactory extends Factory
{
    protected $model = LeadTask::class;

    public function definition(): array
    {
        return [
            'lead_id' => Lead::factory(),
            'assigned_to_id' => User::factory()->agent()->create()->id,
            'title' => fake()->sentence(4),
            'due_at' => now()->addDays(2),
            'completed_at' => null,
            'notes' => fake()->paragraph(),
        ];
    }
}
