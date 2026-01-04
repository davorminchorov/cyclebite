<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\CreateCustomer;

use App\Http\Controllers\Controller;
use App\Scopes\TenantContext;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for creating a customer.
 */
class CreateCustomerController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
        private readonly TenantContext $tenantContext,
    ) {}

    public function __invoke(CreateCustomerRequest $request): JsonResponse
    {
        $command = new CreateCustomerCommand(
            tenantId: $this->tenantContext->getTenantId(),
            name: $request->validated('name'),
            email: $request->validated('email'),
            phone: $request->validated('phone'),
            address: $request->validated('address'),
            notes: $request->validated('notes'),
            tags: $request->validated('tags', []),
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
        ], 201);
    }
}
