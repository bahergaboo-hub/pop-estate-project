<?php

namespace Database\Factories;

use App\Models\Lead;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lead>
 */
class LeadFactory extends Factory
{
    protected $model = Lead::class;

    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'buyer_name' => fake()->name(),
            'buyer_email' => fake()->safeEmail(),
            'buyer_phone' => fake()->phoneNumber(),
            'assigned_agent_id' => User::factory()->agent(),
            'stage' => Lead::STAGE_NEW,
            'budget_min' => fake()->numberBetween(100000, 300000),
            'budget_max' => fake()->numberBetween(300001, 800000),
            'follow_up_at' => now()->addDay(),
            'notes' => fake()->sentence(),
            'source' => fake()->randomElement(['website', 'phone', 'walk-in']),
        ];
    }
}
