<?php

namespace Tests\Unit;

use App\Filament\Resources\Properties\Pages\ManageProperties;
use App\Listeners\SyncPropertyMediaUploads;
use App\Models\Property;
use App\Services\PropertyMediaSyncService;
use Mockery;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SyncPropertyMediaUploadsTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }

    #[Test]
    public function it_syncs_property_media_using_filament_record_saved_payload_arguments(): void
    {
        $mediaSyncService = Mockery::mock(PropertyMediaSyncService::class);
        $mediaSyncService->shouldReceive('sync')
            ->once()
            ->withArgs(function (Property $property, array $galleryImages, array $floorPlanFiles): bool {
                return $property instanceof Property
                    && $galleryImages === ['property-media/gallery/living-room.png']
                    && $floorPlanFiles === ['property-media/floor-plans/floor-plan.pdf'];
            });

        $listener = new SyncPropertyMediaUploads($mediaSyncService);

        $listener->handle(
            new Property,
            [
                'gallery_images' => ['property-media/gallery/living-room.png'],
                'floor_plan_files' => ['property-media/floor-plans/floor-plan.pdf'],
            ],
            new ManageProperties,
        );

        self::addToAssertionCount(1);
    }
}
