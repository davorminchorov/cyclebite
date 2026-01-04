<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\AddAllergen;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for adding an allergen to a customer.
 */
class AddAllergenController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(AddAllergenRequest $request, string $customerId): JsonResponse
    {
        $command = new AddAllergenCommand(
            customerId: $customerId,
            allergen: $request->validated('allergen'),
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
