<?php

namespace App\Services;

use App\Models\Property;
use Illuminate\Support\Collection;

class PropertySearchService
{
    public function __construct(
        protected GeoSearchService $geoSearchService,
        protected PropertyListingCacheService $cacheService
    ) {}

    public function search(array $filters): Collection
    {
        $normalized = $this->normalizeFilters($filters);

        return $this->cacheService->rememberIndex(
            $normalized,
            function () use ($normalized): Collection {
                $query = Property::query()
                    ->approved()
                    ->search($normalized['q'] ?? null)
                    ->priceRange($normalized['price_min'] ?? null, $normalized['price_max'] ?? null)
                    ->areaRange($normalized['area_min'] ?? null, $normalized['area_max'] ?? null)
                    ->ofType($normalized['type'] ?? null)
                    ->amenities($normalized['amenities'] ?? null)
                    ->orderByDesc('featured')
                    ->orderByDesc('approved_at')
                    ->orderByDesc('id');

                if ($this->hasBoundingBox($normalized)) {
                    $box = $normalized['bounding_box'];
                    $query->withinBoundingBox($box['north'], $box['south'], $box['east'], $box['west']);
                }

                if ($this->hasRadius($normalized)) {
                    $query->withinRadius(
                        (float) $normalized['radius_lat'],
                        (float) $normalized['radius_lng'],
                        (float) $normalized['radius_km']
                    );
                }

                $properties = $query->get();

                if (! empty($normalized['polygon'])) {
                    $properties = $this->geoSearchService->withinPolygon($properties, $normalized['polygon']);
                }

                if ($this->hasRadius($normalized)) {
                    $properties = $this->geoSearchService->withinRadius(
                        $properties,
                        (float) $normalized['radius_lat'],
                        (float) $normalized['radius_lng'],
                        (float) $normalized['radius_km']
                    );
                }

                return $properties->values();
            }
        );
    }

    protected function normalizeFilters(array $filters): array
    {
        $polygon = $filters['polygon'] ?? null;

        if (is_string($polygon) && $polygon !== '') {
            $polygon = json_decode($polygon, true) ?: [];
        }

        $normalized = [
            'q' => trim((string) ($filters['q'] ?? $filters['search'] ?? '')),
            'type' => $filters['type'] ?? null,
            'price_min' => $filters['price_min'] ?? $filters['min_price'] ?? null,
            'price_max' => $filters['price_max'] ?? $filters['max_price'] ?? null,
            'area_min' => $filters['area_min'] ?? $filters['min_area'] ?? null,
            'area_max' => $filters['area_max'] ?? $filters['max_area'] ?? null,
            'amenities' => $filters['amenities'] ?? [],
            'polygon' => $polygon ?: [],
            'radius_lat' => $filters['radius_lat'] ?? null,
            'radius_lng' => $filters['radius_lng'] ?? null,
            'radius_km' => $filters['radius_km'] ?? $filters['radius'] ?? null,
        ];

        if (empty($normalized['amenities']) && filled($filters['amenity'] ?? null)) {
            $normalized['amenities'] = $filters['amenity'];
        }

        if (empty($normalized['polygon']) && filled($filters['polygon_geojson'] ?? null)) {
            $decoded = json_decode((string) $filters['polygon_geojson'], true);
            $normalized['polygon'] = is_array($decoded) ? ($decoded['points'] ?? $decoded) : [];
        }

        if (! empty($normalized['polygon']) && ! isset($normalized['bounding_box'])) {
            $normalized['bounding_box'] = $this->geoSearchService->boundingBox($normalized['polygon']);
        }

        return $normalized;
    }

    protected function hasBoundingBox(array $normalized): bool
    {
        return isset($normalized['bounding_box'])
            && is_array($normalized['bounding_box'])
            && count($normalized['bounding_box']) === 4;
    }

    protected function hasRadius(array $normalized): bool
    {
        return filled($normalized['radius_lat'])
            && filled($normalized['radius_lng'])
            && filled($normalized['radius_km'])
            && (float) $normalized['radius_km'] > 0;
    }
}
