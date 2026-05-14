<?php

namespace App\Services;

use App\Models\Property;
use Illuminate\Support\Collection;

class PropertyComparisonService
{
    public const MAX_PROPERTIES = 4;

    /**
     * @return array<int, string>
     */
    public function normalizeIds(mixed $source): array
    {
        if (is_string($source)) {
            $source = array_filter(array_map('trim', explode(',', $source)));
        }

        $ids = collect((array) $source)
            ->map(fn ($id): string => trim((string) $id))
            ->filter()
            ->unique()
            ->take(self::MAX_PROPERTIES)
            ->values();

        return $ids->all();
    }

    /**
     * @param  array<int, string|int>  $currentIds
     * @return array<int, string>
     */
    public function add(array $currentIds, Property $property): array
    {
        return $this->normalizeIds([
            ...$currentIds,
            (string) $property->getKey(),
        ]);
    }

    /**
     * @param  array<int, string|int>  $currentIds
     * @return array<int, string>
     */
    public function remove(array $currentIds, Property $property): array
    {
        $propertyId = (string) $property->getKey();

        return collect($this->normalizeIds($currentIds))
            ->reject(fn (string $id): bool => $id === $propertyId)
            ->values()
            ->all();
    }

    /**
     * @param  array<int, string|int>  $ids
     * @return Collection<int, Property>
     */
    public function properties(array $ids): Collection
    {
        $ids = $this->normalizeIds($ids);

        if ($ids === []) {
            return collect();
        }

        return Property::query()
            ->approved()
            ->whereIn((new Property)->getKeyName(), $ids)
            ->get()
            ->sortBy(fn (Property $property): int|false => array_search((string) $property->getKey(), $ids, true))
            ->values();
    }

    /**
     * @param  Collection<int, Property>  $properties
     * @return array<int, array{label:string, values:array<int, string>}>
     */
    public function rows(Collection $properties): array
    {
        return [
            $this->row('Price', $properties, fn (Property $property): string => '$'.number_format((float) $property->price, 0)),
            $this->row('Area', $properties, fn (Property $property): string => $property->area_sqft ? number_format($property->area_sqft).' sqft' : 'N/A'),
            $this->row('Type', $properties, fn (Property $property): string => ucfirst((string) $property->property_type)),
            $this->row('Amenities', $properties, fn (Property $property): string => collect($property->amenities ?? [])
                ->map(fn ($amenity): string => ucfirst((string) $amenity))
                ->implode(', ') ?: 'None'),
            $this->row('Bedrooms', $properties, fn (Property $property): string => (string) ($property->bedrooms ?? 'N/A')),
            $this->row('Bathrooms', $properties, fn (Property $property): string => (string) ($property->bathrooms ?? 'N/A')),
        ];
    }

    /**
     * @param  Collection<int, Property>  $properties
     * @param  callable(Property): string  $callback
     * @return array{label:string, values:array<int, string>}
     */
    protected function row(string $label, Collection $properties, callable $callback): array
    {
        return [
            'label' => $label,
            'values' => $properties->map($callback)->values()->all(),
        ];
    }
}
