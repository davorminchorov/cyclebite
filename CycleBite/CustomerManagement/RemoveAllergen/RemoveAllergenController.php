<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\RemoveAllergen;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for removing an allergen from a customer.
 */
class RemoveAllergenController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(string $customerId, string $allergen): JsonResponse
    {
        $command = new RemoveAllergenCommand(
            customerId: $customerId,
            allergen: $allergen,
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
