<?php

namespace Tests\Unit;

use App\Models\Property;
use App\Services\PropertyComparisonService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PropertyComparisonServiceTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_limits_comparison_to_four_approved_properties(): void
    {
        $service = new PropertyComparisonService;
        $approved = Property::factory()->count(5)->create();
        $pending = Property::factory()->pending()->create();

        $ids = $service->normalizeIds([
            ...$approved->pluck('id')->all(),
            $pending->id,
        ]);

        $properties = $service->properties($ids);

        $this->assertCount(4, $ids);
        $this->assertCount(4, $properties);
        $this->assertFalse($properties->contains('id', $pending->id));
    }

    #[Test]
    public function it_builds_comparison_rows_for_price_area_type_and_amenities(): void
    {
        $service = new PropertyComparisonService;
        $property = new Property([
            'price' => 4800000,
            'area_sqft' => 2250,
            'property_type' => 'apartment',
            'amenities' => ['balcony', 'security'],
        ]);

        $rows = collect($service->rows(collect([$property])))->pluck('values', 'label');

        $this->assertSame(['$4,800,000'], $rows['Price']);
        $this->assertSame(['2,250 sqft'], $rows['Area']);
        $this->assertSame(['Apartment'], $rows['Type']);
        $this->assertSame(['Balcony, Security'], $rows['Amenities']);
    }
}
