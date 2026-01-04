<?php

declare(strict_types=1);

namespace CycleBite\Ordering\RejectModification;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for rejecting an order modification request.
 */
class RejectModificationController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(RejectModificationRequest $request, string $orderId): JsonResponse
    {
        $command = new RejectModificationCommand(
            orderId: $orderId,
            rejectedBy: (string) $request->user()?->id,
            reason: $request->validated('reason'),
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
