<?php

declare(strict_types=1);

namespace CycleBite\Ordering\RequestOrderModification;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for requesting an order modification.
 */
class RequestOrderModificationController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(RequestOrderModificationRequest $request, string $orderId): JsonResponse
    {
        $command = new RequestOrderModificationCommand(
            orderId: $orderId,
            requestedBy: (string) $request->user()?->id,
            changeRequest: $request->validated('change_request'),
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
