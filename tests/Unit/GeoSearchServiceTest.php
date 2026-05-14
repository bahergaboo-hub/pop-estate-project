<?php

namespace Tests\Unit;

use App\Models\Property;
use App\Services\GeoSearchService;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class GeoSearchServiceTest extends TestCase
{
    #[Test]
    public function it_detects_points_inside_and_outside_a_polygon(): void
    {
        $service = new GeoSearchService;

        $inside = new Property([
            'title' => 'Inside',
            'latitude' => 30.5,
            'longitude' => 31.5,
        ]);

        $outside = new Property([
            'title' => 'Outside',
            'latitude' => 32.0,
            'longitude' => 33.0,
        ]);

        $polygon = [
            ['lat' => 30.0, 'lng' => 31.0],
            ['lat' => 30.0, 'lng' => 32.0],
            ['lat' => 31.0, 'lng' => 32.0],
            ['lat' => 31.0, 'lng' => 31.0],
        ];

        $results = $service->withinPolygon(new Collection([$inside, $outside]), $polygon);

        $this->assertCount(1, $results);
        $this->assertSame('Inside', $results->first()->title);
    }

    #[Test]
    public function it_filters_by_radius_using_distance_calculation(): void
    {
        $service = new GeoSearchService;

        $center = new Property([
            'title' => 'Center',
            'latitude' => 30.0,
            'longitude' => 31.0,
        ]);

        $farAway = new Property([
            'title' => 'Far',
            'latitude' => 32.0,
            'longitude' => 34.0,
        ]);

        $results = $service->withinRadius(new Collection([$center, $farAway]), 30.0, 31.0, 20);

        $this->assertCount(1, $results);
        $this->assertSame('Center', $results->first()->title);
    }
}
