<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\UpdateCustomer;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for updating a customer.
 */
class UpdateCustomerController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(UpdateCustomerRequest $request, string $customerId): JsonResponse
    {
        $command = new UpdateCustomerCommand(
            customerId: $customerId,
            name: $request->validated('name'),
            email: $request->validated('email'),
            phone: $request->validated('phone'),
            address: $request->validated('address'),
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
                'type' => 'customers',
                'id' => $result->getValue(),
            ],
        ]);
    }
}
