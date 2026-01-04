<?php

declare(strict_types=1);

namespace CycleBite\Portal\PlacePortalOrder;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use CycleBite\CustomerManagement\Customer;
use Illuminate\Http\JsonResponse;

/**
 * Controller for placing an order through the customer portal.
 */
class PlacePortalOrderController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(PlacePortalOrderRequest $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('sanctum');

        if ($customer === null) {
            return response()->json([
                'errors' => [
                    [
                        'status' => '401',
                        'title' => 'Unauthorized',
                        'detail' => 'Not authenticated.',
                    ],
                ],
            ], 401);
        }

        $command = new PlacePortalOrderCommand(
            customerId: $customer->id,
            tenantId: $customer->tenant_id,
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
                        'title' => 'Order Failed',
                        'detail' => $result->getError(),
                    ],
                ],
            ], 422);
        }

        $data = $result->getValue();

        return response()->json([
            'data' => [
                'type' => 'orders',
                'id' => $data['order_id'],
                'attributes' => [
                    'total_cents' => $data['total_cents'],
                    'message' => 'Order placed successfully.',
                ],
            ],
        ], 201);
    }
}
