<?php

namespace App\Observers;

use App\Events\PropertyApproved;
use App\Models\Property;
use App\Services\PropertyListingCacheService;
use Illuminate\Support\Str;

class PropertyObserver
{
    public function saving(Property $property): void
    {
        if (blank($property->slug) || $property->isDirty('title')) {
            $property->slug = $this->uniqueSlug($property);
        }

        $property->searchable_text = $property->buildSearchableText();

        if ($property->status === Property::STATUS_APPROVED && blank($property->listed_at)) {
            $property->listed_at = now();
        }
    }

    public function saved(Property $property): void
    {
        $this->flushPropertyCache();

        if ($property->wasChanged('status') && $property->status === Property::STATUS_APPROVED) {
            event(new PropertyApproved($property->fresh(['submittedBy', 'approvedBy'])));
        }
    }

    public function deleted(Property $property): void
    {
        $this->flushPropertyCache();
    }

    protected function uniqueSlug(Property $property): string
    {
        $baseSlug = Str::slug((string) $property->title);
        $slug = $baseSlug;
        $counter = 2;

        while (
            filled($slug)
            && Property::query()
                ->when($property->exists, fn ($query) => $query->whereKeyNot($property->getKey()))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug ?: Str::random(8);
    }

    protected function flushPropertyCache(): void
    {
        app(PropertyListingCacheService::class)->flushIndex();
    }
}
