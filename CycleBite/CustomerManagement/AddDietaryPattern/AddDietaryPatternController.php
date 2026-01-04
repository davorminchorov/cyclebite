<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\AddDietaryPattern;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for adding a dietary pattern to a customer.
 */
class AddDietaryPatternController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(AddDietaryPatternRequest $request, string $customerId): JsonResponse
    {
        $command = new AddDietaryPatternCommand(
            customerId: $customerId,
            dietaryPattern: $request->validated('dietary_pattern'),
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
