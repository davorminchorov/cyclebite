<?php

declare(strict_types=1);

namespace CycleBite\Portal\UpdateDietaryProfile;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use CycleBite\CustomerManagement\Customer;
use Illuminate\Http\JsonResponse;

/**
 * Controller for updating customer dietary profile through the portal.
 */
class UpdateDietaryProfileController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(UpdateDietaryProfileRequest $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('sanctum');

        if ($customer === null) {
            return response()->json([
                'errors' => [
                    [
                        'status' => '401',
                        'title' => 'Unauthorized',
                        'detail' => 'Not authenticated.',
                    ],
                ],
            ], 401);
        }

        $command = new UpdateDietaryProfileCommand(
            customerId: $customer->id,
            tenantId: $customer->tenant_id,
            allergens: $request->validated('allergens'),
            dietaryPatterns: $request->validated('dietary_patterns'),
            specialInstructions: $request->validated('special_instructions'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return response()->json([
                'errors' => [
                    [
                        'status' => '422',
                        'title' => 'Update Failed',
                        'detail' => $result->getError(),
                    ],
                ],
            ], 422);
        }

        return response()->json([
            'data' => [
                'type' => 'customers',
                'id' => $result->getValue(),
                'attributes' => [
                    'message' => 'Dietary profile updated successfully.',
                ],
            ],
        ]);
    }
}
