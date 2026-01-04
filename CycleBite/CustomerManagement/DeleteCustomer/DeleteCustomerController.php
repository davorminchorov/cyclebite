<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\DeleteCustomer;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for deleting a customer.
 */
class DeleteCustomerController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(string $customerId): JsonResponse
    {
        $command = new DeleteCustomerCommand(
            customerId: $customerId,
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
