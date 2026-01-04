<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\UntagCustomer;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for untagging a customer.
 */
class UntagCustomerController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(string $customerId, string $tag): JsonResponse
    {
        $command = new UntagCustomerCommand(
            customerId: $customerId,
            tag: $tag,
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

        return response()->json(null, 204);
    }
}
