<?php

namespace Domain\Order\Actions;

use Domain\Order\DataTransferObjects\OrderFilterDTO;
use Domain\Order\Models\Entities\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetDriverOrdersAction
{
    public function execute(int $driverId, OrderFilterDTO $filter): LengthAwarePaginator
    {
        $query = Order::with('driver')
            ->where('driver_id', $driverId);

        if ($filter->status !== null) {
            $query->ofStatus($filter->status);
        }

        return $query
            ->latest()
            ->paginate($filter->perPage);
    }
}
