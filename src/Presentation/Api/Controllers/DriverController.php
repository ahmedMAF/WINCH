<?php

namespace Presentation\Api\Controllers;

use Domain\Driver\Exceptions\DriverNotFoundException;
use Domain\Driver\Models\Entities\Driver;
use Domain\Order\Contracts\OrderServiceContract;
use Domain\Order\DataTransferObjects\OrderFilterDTO;
use Domain\Order\Enums\OrderStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Presentation\Api\Requests\GetDriverOrdersRequest;
use Presentation\Api\Resources\OrderResource;

class DriverController extends Controller
{
    public function __construct(
        private readonly OrderServiceContract $orderService,
    ) {}

    public function orders(GetDriverOrdersRequest $request, int $id): JsonResponse
    {
        if (!Driver::find($id)) {
            return response()->json(['message' => "Driver [{$id}] not found."], 404);
        }

        $status = $request->filled('status')
            ? OrderStatus::from($request->input('status'))
            : null;

        $filter = new OrderFilterDTO(
            status:  $status,
            perPage: (int) $request->input('per_page', 15),
        );

        $paginated = $this->orderService->getDriverOrders($id, $filter);

        return response()->json([
            'data'  => OrderResource::collection($paginated->items()),
            'meta'  => [
                'current_page' => $paginated->currentPage(),
                'per_page'     => $paginated->perPage(),
                'total'        => $paginated->total(),
                'last_page'    => $paginated->lastPage(),
            ],
        ]);
    }
}
