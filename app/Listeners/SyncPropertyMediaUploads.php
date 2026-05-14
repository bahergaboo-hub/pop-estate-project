<?php

namespace App\Listeners;

use App\Filament\Resources\Properties\Pages\ManageProperties;
use App\Models\Property;
use App\Services\PropertyMediaSyncService;
use Filament\Resources\Pages\Page;
use Illuminate\Database\Eloquent\Model;

class SyncPropertyMediaUploads
{
    public function __construct(protected PropertyMediaSyncService $mediaSyncService) {}

    /**
     * Filament dispatches `RecordSaved` through Laravel's event bus as the raw
     * payload values, so the listener must accept the record, data, and page.
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(Model $record, array $data, Page $page): void
    {
        if (! $record instanceof Property) {
            return;
        }

        if (! $page instanceof ManageProperties) {
            return;
        }

        $this->mediaSyncService->sync(
            $record,
            $data['gallery_images'] ?? [],
            $data['floor_plan_files'] ?? [],
        );
    }
}
