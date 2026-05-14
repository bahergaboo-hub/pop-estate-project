<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Services\PropertySearchService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PropertyFilteringAndCachingTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function property_query_scopes_filter_by_price_area_and_type(): void
    {
        $matchingProperty = Property::factory()->create([
            'price' => 350000,
            'area_sqft' => 1200,
            'property_type' => 'apartment',
        ]);

        Property::factory()->create([
            'price' => 900000,
            'area_sqft' => 1200,
            'property_type' => 'apartment',
        ]);

        Property::factory()->create([
            'price' => 350000,
            'area_sqft' => 3500,
            'property_type' => 'villa',
        ]);

        $ids = Property::query()
            ->priceRange(300000, 400000)
            ->areaRange(1000, 1500)
            ->ofType('apartment')
            ->pluck('id')
            ->all();

        $this->assertSame([$matchingProperty->id], $ids);
    }

    #[Test]
    public function property_listing_cache_is_invalidated_when_a_property_changes(): void
    {
        Cache::flush();

        $property = Property::factory()->create([
            'status' => Property::STATUS_APPROVED,
            'title' => 'Cached Listing',
        ]);

        $searchService = app(PropertySearchService::class);

        $this->assertTrue($searchService->search([])->contains('id', $property->id));

        $property->forceFill([
            'status' => Property::STATUS_PENDING,
        ])->save();

        $this->assertFalse($searchService->search([])->contains('id', $property->id));
    }
}
