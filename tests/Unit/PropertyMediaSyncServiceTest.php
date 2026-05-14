<?php

namespace Tests\Unit;

use App\Models\Property;
use App\Services\PropertyMediaSyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PropertyMediaSyncServiceTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_moves_uploaded_files_into_the_property_media_collections(): void
    {
        Storage::fake('public');

        $property = Property::factory()->create([
            'status' => Property::STATUS_APPROVED,
            'approved_at' => now(),
            'listed_at' => now(),
        ]);

        $galleryPath = 'property-media/gallery/living-room.png';
        $floorPlanPath = 'property-media/floor-plans/floor-plan.png';

        $imageBinary = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+Wn6QAAAAASUVORK5CYII='
        );

        Storage::disk('public')->put($galleryPath, $imageBinary);
        Storage::disk('public')->put($floorPlanPath, $imageBinary);

        app(PropertyMediaSyncService::class)->sync(
            $property,
            [$galleryPath],
            [$floorPlanPath],
        );

        $property->refresh();

        $this->assertCount(1, $property->getMedia('gallery'));
        $this->assertCount(1, $property->getMedia('floor-plans'));
        $this->assertSame('living-room.png', $property->getMedia('gallery')->first()->file_name);
        $this->assertSame('floor-plan.png', $property->getMedia('floor-plans')->first()->file_name);
        $this->assertNotNull($property->primaryImageUrl());
        Storage::disk('public')->assertMissing($galleryPath);
        Storage::disk('public')->assertMissing($floorPlanPath);
    }

    #[Test]
    public function it_does_not_return_broken_urls_for_missing_media_files(): void
    {
        Storage::fake('public');

        $property = Property::factory()->create([
            'status' => Property::STATUS_APPROVED,
            'approved_at' => now(),
            'listed_at' => now(),
        ]);

        $path = 'property-media/gallery/missing-later.png';

        Storage::disk('public')->put($path, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+Wn6QAAAAASUVORK5CYII='
        ));

        app(PropertyMediaSyncService::class)->sync($property, [$path]);

        $property->refresh();
        $media = $property->getFirstMedia('gallery');

        $this->assertNotNull($property->primaryImageUrl());

        Storage::disk('public')->delete($media->getPathRelativeToRoot());

        $this->assertNull($property->primaryImageUrl());
    }
}
