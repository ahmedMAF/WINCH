<?php

namespace Domain\Order\Services;

use Domain\Order\Actions\AssignOrderAction;
use Domain\Order\Actions\GetDriverOrdersAction;
use Domain\Order\Contracts\OrderServiceContract;
use Domain\Order\DataTransferObjects\OrderFilterDTO;
use Domain\Order\Models\Entities\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrderService implements OrderServiceContract
{
    public function __construct(
        private readonly AssignOrderAction     $assignOrder,
        private readonly GetDriverOrdersAction $getDriverOrders,
    ) {}

    public function assignOrder(int $orderId): Order
    {
        return $this->assignOrder->execute($orderId);
    }

    public function getDriverOrders(int $driverId, OrderFilterDTO $filter): LengthAwarePaginator
    {
        return $this->getDriverOrders->execute($driverId, $filter);
    }
}
