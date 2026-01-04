<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\TagCustomer;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for tagging a customer.
 */
class TagCustomerController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(TagCustomerRequest $request, string $customerId): JsonResponse
    {
        $command = new TagCustomerCommand(
            customerId: $customerId,
            tag: $request->validated('tag'),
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
