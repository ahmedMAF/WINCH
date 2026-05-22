<?php

namespace Presentation\Api\Controllers;

use Domain\Order\Contracts\OrderServiceContract;
use Domain\Order\Exceptions\NoAvailableDriverException;
use Domain\Order\Exceptions\OrderAlreadyAssignedException;
use Domain\Order\Exceptions\OrderNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Presentation\Api\Resources\OrderResource;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderServiceContract $orderService,
    ) {}

    public function assign(int $id): JsonResponse
    {
        try {
            $order = $this->orderService->assignOrder($id);

            return response()->json([
                'message' => 'Order assigned successfully.',
                'data'    => new OrderResource($order),
            ]);
        } catch (OrderNotFoundException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        } catch (OrderAlreadyAssignedException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        } catch (NoAvailableDriverException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
