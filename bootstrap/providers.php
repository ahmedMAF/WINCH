<?php

use App\Providers\AppServiceProvider;
use Domain\Driver\Providers\DriverServiceProvider;
use Domain\Order\Providers\OrderServiceProvider;
use Presentation\Api\Providers\ApiServiceProvider;

return [
    AppServiceProvider::class,
    DriverServiceProvider::class,
    OrderServiceProvider::class,
    ApiServiceProvider::class,
];
