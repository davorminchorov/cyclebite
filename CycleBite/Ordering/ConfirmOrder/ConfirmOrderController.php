<?php

declare(strict_types=1);

namespace CycleBite\Ordering\ConfirmOrder;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller for confirming an order.
 */
class ConfirmOrderController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(Request $request, string $orderId): JsonResponse
    {
        $command = new ConfirmOrderCommand(
            orderId: $orderId,
            confirmedBy: (string) $request->user()?->id,
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return response()->json([
                'errors' => [
                    [
                        'status' => '422',
                        'title' => 'Error',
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
        ]);
    }
}
