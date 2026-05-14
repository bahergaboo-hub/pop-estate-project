<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PropertySearchTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_returns_only_properties_inside_the_polygon_filter(): void
    {
        $inside = Property::factory()->create([
            'title' => 'Inside Polygon Home',
            'city' => 'Cairo',
            'latitude' => 30.5,
            'longitude' => 31.5,
        ]);

        $outside = Property::factory()->create([
            'title' => 'Outside Polygon Home',
            'city' => 'Alexandria',
            'latitude' => 32.0,
            'longitude' => 33.0,
        ]);

        $polygon = json_encode([
            'points' => [
                ['lat' => 30.0, 'lng' => 31.0],
                ['lat' => 30.0, 'lng' => 32.0],
                ['lat' => 31.0, 'lng' => 32.0],
                ['lat' => 31.0, 'lng' => 31.0],
            ],
        ]);

        $response = $this->get(route('properties.list', ['polygon_geojson' => $polygon]));

        $response->assertOk();
        $response->assertSee($inside->title);
        $response->assertDontSee($outside->title);
    }
}
