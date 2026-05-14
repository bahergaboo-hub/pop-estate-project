<?php

namespace App\Providers;

use App\Events\PropertyApproved;
use App\Listeners\InvalidatePropertyListingCache;
use App\Listeners\NotifyPropertyAgent;
use App\Listeners\SyncPropertyMediaUploads;
use App\Listeners\UpdatePropertySearchIndex;
use Filament\Resources\Events\RecordSaved;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        PropertyApproved::class => [
            NotifyPropertyAgent::class,
            UpdatePropertySearchIndex::class,
            InvalidatePropertyListingCache::class,
        ],
        RecordSaved::class => [
            SyncPropertyMediaUploads::class,
        ],
    ];
}
