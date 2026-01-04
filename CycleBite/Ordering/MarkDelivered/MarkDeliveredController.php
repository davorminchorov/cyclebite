<?php

declare(strict_types=1);

namespace CycleBite\Ordering\MarkDelivered;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller for marking order as delivered.
 */
class MarkDeliveredController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(Request $request, string $orderId): JsonResponse
    {
        $command = new MarkDeliveredCommand(
            orderId: $orderId,
            deliveredBy: (string) $request->user()?->id,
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
