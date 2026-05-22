<?php

namespace Domain\Driver\Contracts;

use Domain\Driver\Models\Entities\Driver;

/**
 * The public gateway into the Driver domain.
 * External domains depend on this interface — never on the concrete Service.
 */
interface DriverServiceContract
{
    /**
     * Find the nearest available driver to a given pickup location.
     * Returns null when no eligible driver exists.
     */
    public function findNearestAvailable(float $pickupLat, float $pickupLng): ?Driver;
}
