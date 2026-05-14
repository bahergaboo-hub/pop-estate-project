<?php

namespace App\Listeners;

use App\Events\PropertyApproved;

class UpdatePropertySearchIndex
{
    public function handle(PropertyApproved $event): void
    {
        $property = $event->property;

        $property->forceFill([
            'searchable_text' => $property->buildSearchableText(),
            'search_indexed_at' => now(),
        ])->saveQuietly();
    }
}
