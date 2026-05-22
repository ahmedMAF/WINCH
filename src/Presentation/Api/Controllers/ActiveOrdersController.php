<?php

namespace Presentation\Api\Controllers;

use Domain\Order\Models\Entities\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Presentation\Api\Resources\OrderResource;

class ActiveOrdersController extends Controller
{
    public function index(): JsonResponse
    {
        $orders = Order::with('driver')
            ->active()
            ->latest()
            ->paginate(20);

        return response()->json([
            'data' => OrderResource::collection($orders->items()),
            'meta' => [
                'current_page' => $orders->currentPage(),
                'per_page'     => $orders->perPage(),
                'total'        => $orders->total(),
                'last_page'    => $orders->lastPage(),
            ],
        ]);
    }
}
