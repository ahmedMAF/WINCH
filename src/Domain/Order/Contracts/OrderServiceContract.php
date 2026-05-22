<?php

namespace Domain\Order\Contracts;

use Domain\Order\DataTransferObjects\OrderFilterDTO;
use Domain\Order\Models\Entities\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * The public gateway into the Order domain.
 */
interface OrderServiceContract
{
    public function assignOrder(int $orderId): Order;

    public function getDriverOrders(int $driverId, OrderFilterDTO $filter): LengthAwarePaginator;
}
