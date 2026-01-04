<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\SetDietaryProfile;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for setting a customer's dietary profile.
 */
class SetDietaryProfileController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(SetDietaryProfileRequest $request, string $customerId): JsonResponse
    {
        $command = new SetDietaryProfileCommand(
            customerId: $customerId,
            allergens: $request->validated('allergens', []),
            dietaryPatterns: $request->validated('dietary_patterns', []),
            specialInstructions: $request->validated('special_instructions'),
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
