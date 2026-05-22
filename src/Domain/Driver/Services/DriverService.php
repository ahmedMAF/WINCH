<?php

namespace Domain\Driver\Services;

use Domain\Driver\Actions\FindNearestAvailableDriverAction;
use Domain\Driver\Contracts\DriverServiceContract;
use Domain\Driver\Models\Entities\Driver;

class DriverService implements DriverServiceContract
{
    public function __construct(
        private readonly FindNearestAvailableDriverAction $findNearestAvailableDriver,
    ) {}

    public function findNearestAvailable(float $pickupLat, float $pickupLng): ?Driver
    {
        return $this->findNearestAvailableDriver->execute($pickupLat, $pickupLng);
    }
}
