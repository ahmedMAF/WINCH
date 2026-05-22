<?php

namespace Domain\Order\Observers;

use Domain\Order\Models\Entities\Order;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    public function updated(Order $order): void
    {
        if ($order->wasChanged('status')) {
            Log::info('Order status changed', [
                'order_id'   => $order->id,
                'from'       => $order->getOriginal('status'),
                'to'         => $order->status->value,
                'driver_id'  => $order->driver_id,
            ]);
        }
    }
}
