<?php

namespace Domain\Driver\Actions;

use Domain\Driver\Models\Entities\Driver;

/**
 * Finds the nearest available driver using Haversine formula.
 *
 * Production note: For high-traffic systems replace the PHP-level sort with a
 * PostgreSQL earth_distance / ST_DWithin query that applies a bounding-box
 * pre-filter in SQL, dramatically reducing the working set before the exact
 * distance calculation. The interface stays the same — only the Service changes.
 */
class FindNearestAvailableDriverAction
{
    private const EARTH_RADIUS_KM = 6371.0;

    public function execute(float $pickupLat, float $pickupLng): ?Driver
    {
        $candidates = Driver::available()
            ->withoutActiveOrder()
            ->get();

        if ($candidates->isEmpty()) {
            return null;
        }

        return $candidates
            ->map(fn (Driver $driver) => [
                'driver'   => $driver,
                'distance' => $this->haversineKm(
                    $pickupLat, $pickupLng,
                    $driver->latitude, $driver->longitude
                ),
            ])
            ->sortBy('distance')
            ->first()['driver'];
    }

    private function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return self::EARTH_RADIUS_KM * 2 * asin(sqrt($a));
    }
}
