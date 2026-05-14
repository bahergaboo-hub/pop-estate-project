<?php

namespace App\Listeners;

use App\Events\PropertyApproved;
use App\Services\PropertyListingCacheService;

class InvalidatePropertyListingCache
{
    public function __construct(protected PropertyListingCacheService $cacheService) {}

    public function handle(PropertyApproved $event): void
    {
        $this->cacheService->flushIndex();
    }
}
