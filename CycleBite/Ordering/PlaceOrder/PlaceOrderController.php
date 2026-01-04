<?php

declare(strict_types=1);

namespace CycleBite\Ordering\PlaceOrder;

use App\Http\Controllers\Controller;
use App\Scopes\TenantContext;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for placing an order.
 */
class PlaceOrderController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
        private readonly TenantContext $tenantContext,
    ) {}

    public function __invoke(PlaceOrderRequest $request): JsonResponse
    {
        $command = new PlaceOrderCommand(
            tenantId: $this->tenantContext->getTenantId(),
            customerId: $request->validated('customer_id'),
            cycleMenuId: $request->validated('cycle_menu_id'),
            orderDate: $request->validated('order_date'),
            items: $request->validated('items'),
            notes: $request->validated('notes'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return response()->json([
                'errors' => [
                    [
                        'status' => '422',
                        'title' => 'Validation Error',
                        'detail' => $result->getError(),
                    ],
                ],
            ], 422);
        }

        return response()->json([
            'data' => [
                'type' => 'orders',
                'id' => $result->getValue(),
            ],
        ], 201);
    }
}
