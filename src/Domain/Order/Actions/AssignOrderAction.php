<?php

namespace Domain\Order\Actions;

use Domain\Driver\Contracts\DriverServiceContract;
use Domain\Driver\Models\Entities\Driver;
use Domain\Order\Enums\OrderStatus;
use Domain\Order\Exceptions\NoAvailableDriverException;
use Domain\Order\Exceptions\OrderAlreadyAssignedException;
use Domain\Order\Exceptions\OrderNotFoundException;
use Domain\Order\Models\Entities\Order;
use Illuminate\Support\Facades\DB;

class AssignOrderAction
{
    public function __construct(
        private readonly DriverServiceContract $driverService,
    ) {}

    /**
     * Assign an order to the nearest available driver.
     *
     * Uses a DB transaction with row-level locking (SELECT FOR UPDATE) to prevent
     * two concurrent requests from assigning the same driver to different orders.
     */
    public function execute(int $orderId): Order
    {
        return DB::transaction(function () use ($orderId) {
            // Lock the order row to prevent concurrent assignment of the same order.
            $order = Order::lockForUpdate()->find($orderId);

            if (!$order) {
                throw new OrderNotFoundException($orderId);
            }

            if (!$order->status->isPending()) {
                throw new OrderAlreadyAssignedException();
            }

            $driver = $this->driverService->findNearestAvailable(
                $order->pickup_latitude,
                $order->pickup_longitude,
            );

            if (!$driver) {
                throw new NoAvailableDriverException();
            }

            // Lock the chosen driver row to prevent double-assignment.
            $driver = Driver::lockForUpdate()->find($driver->id);

            if (!$driver || !$driver->is_available || $driver->activeOrders()->exists()) {
                throw new NoAvailableDriverException();
            }

            $order->update([
                'driver_id'   => $driver->id,
                'status'      => OrderStatus::Assigned,
                'assigned_at' => now(),
            ]);

            return $order->load('driver');
        });
    }
}
