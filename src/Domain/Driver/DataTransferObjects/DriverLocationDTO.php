<?php

namespace Domain\Driver\DataTransferObjects;

readonly class DriverLocationDTO
{
    public function __construct(
        public float $latitude,
        public float $longitude,
    ) {}
}
