<?php

namespace App\Services;

use App\Models\Property;
use Illuminate\Support\Collection;

class GeoSearchService
{
    public function withinRadius(Collection $properties, float $latitude, float $longitude, float $radiusKm): Collection
    {
        return $properties->filter(function (Property $property) use ($latitude, $longitude, $radiusKm): bool {
            if (! filled($property->latitude) || ! filled($property->longitude)) {
                return false;
            }

            return $this->distanceKm(
                (float) $property->latitude,
                (float) $property->longitude,
                $latitude,
                $longitude
            ) <= $radiusKm;
        })->values();
    }

    public function withinPolygon(Collection $properties, array $polygon): Collection
    {
        return $properties->filter(function (Property $property) use ($polygon): bool {
            if (! filled($property->latitude) || ! filled($property->longitude)) {
                return false;
            }

            return $this->pointInPolygon((float) $property->latitude, (float) $property->longitude, $polygon);
        })->values();
    }

    public function pointInPolygon(float $latitude, float $longitude, array $polygon): bool
    {
        $points = $this->normalizePolygon($polygon);
        $count = count($points);

        if ($count < 3) {
            return false;
        }

        $inside = false;

        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            $xi = $points[$i]['lng'];
            $yi = $points[$i]['lat'];
            $xj = $points[$j]['lng'];
            $yj = $points[$j]['lat'];

            $intersects = (($yi > $latitude) !== ($yj > $latitude))
                && ($longitude < ($xj - $xi) * ($latitude - $yi) / (($yj - $yi) ?: 0.0000001) + $xi);

            if ($intersects) {
                $inside = ! $inside;
            }
        }

        return $inside;
    }

    public function distanceKm(float $fromLat, float $fromLng, float $toLat, float $toLng): float
    {
        $earthRadius = 6371.0;

        $latFrom = deg2rad($fromLat);
        $lngFrom = deg2rad($fromLng);
        $latTo = deg2rad($toLat);
        $lngTo = deg2rad($toLng);

        $latDelta = $latTo - $latFrom;
        $lngDelta = $lngTo - $lngFrom;

        $a = sin($latDelta / 2) ** 2
            + cos($latFrom) * cos($latTo) * sin($lngDelta / 2) ** 2;

        return $earthRadius * (2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    public function boundingBox(array $polygon): array
    {
        $points = $this->normalizePolygon($polygon);

        $lats = array_column($points, 'lat');
        $lngs = array_column($points, 'lng');

        return [
            'north' => max($lats),
            'south' => min($lats),
            'east' => max($lngs),
            'west' => min($lngs),
        ];
    }

    /**
     * @return array<int, array{lat: float, lng: float}>
     */
    protected function normalizePolygon(array $polygon): array
    {
        return array_values(array_map(function ($point): array {
            if (is_array($point) && array_key_exists('lat', $point) && array_key_exists('lng', $point)) {
                return [
                    'lat' => (float) $point['lat'],
                    'lng' => (float) $point['lng'],
                ];
            }

            if (is_array($point) && array_key_exists('latitude', $point) && array_key_exists('longitude', $point)) {
                return [
                    'lat' => (float) $point['latitude'],
                    'lng' => (float) $point['longitude'],
                ];
            }

            if (is_string($point)) {
                $decoded = json_decode($point, true) ?: [];

                return [
                    'lat' => (float) ($decoded['lat'] ?? 0),
                    'lng' => (float) ($decoded['lng'] ?? 0),
                ];
            }

            return [
                'lat' => (float) ($point[0] ?? 0),
                'lng' => (float) ($point[1] ?? 0),
            ];
        }, $polygon));
    }
}
