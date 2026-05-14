<?php

namespace App\Services;

use App\Models\Property;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PropertyMediaSyncService
{
    public function sync(Property $property, array $galleryFiles = [], array $floorPlanFiles = [], string $disk = 'public'): void
    {
        $this->importFiles($property, $galleryFiles, 'gallery', $disk);
        $this->importFiles($property, $floorPlanFiles, 'floor-plans', $disk);
    }

    /**
     * @param  array<int, mixed>  $files
     */
    protected function importFiles(Property $property, array $files, string $collection, string $disk): void
    {
        foreach (Arr::wrap($files) as $path) {
            if (! is_string($path) || blank($path)) {
                continue;
            }

            if (! Storage::disk($disk)->exists($path)) {
                continue;
            }

            try {
                $property->addMedia(Storage::disk($disk)->path($path))
                    ->usingFileName(basename($path))
                    ->toMediaCollection($collection);
            } catch (Throwable) {
                continue;
            }

            Storage::disk($disk)->delete($path);
        }
    }
}
