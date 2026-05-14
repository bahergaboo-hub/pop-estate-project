<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    protected $model = Property::class;

    public function definition(): array
    {
        $title = fake()->unique()->streetName().' Residence';

        return [
            'submitted_by_id' => User::factory(),
            'approved_by_id' => null,
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 999),
            'description' => fake()->paragraphs(3, true),
            'property_type' => fake()->randomElement(['apartment', 'villa', 'townhouse', 'penthouse', 'office']),
            'status' => Property::STATUS_APPROVED,
            'price' => fake()->numberBetween(150000, 2500000),
            'bedrooms' => fake()->numberBetween(1, 6),
            'bathrooms' => fake()->randomFloat(1, 1, 5),
            'area_sqft' => fake()->numberBetween(600, 7000),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'postal_code' => fake()->postcode(),
            'country' => fake()->randomElement(['Egypt', 'United States', 'United Arab Emirates']),
            'latitude' => fake()->randomFloat(7, 24.0, 41.0),
            'longitude' => fake()->randomFloat(7, -125.0, 55.0),
            'amenities' => array_values(array_filter([
                'pool',
                'parking',
                'gym',
                'garden',
                'security',
            ], fn ($_amenity) => fake()->boolean(50))),
            'virtual_tour_url' => fake()->url(),
            'floor_plan_url' => fake()->url(),
            'featured' => fake()->boolean(25),
            'listed_at' => now(),
            'approved_at' => now(),
            'rejected_at' => null,
            'rejection_note' => null,
            'searchable_text' => null,
            'search_indexed_at' => null,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'status' => Property::STATUS_PENDING,
            'approved_at' => null,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => Property::STATUS_REJECTED,
            'approved_at' => null,
            'rejected_at' => now(),
            'rejection_note' => fake()->sentence(),
        ]);
    }
}
