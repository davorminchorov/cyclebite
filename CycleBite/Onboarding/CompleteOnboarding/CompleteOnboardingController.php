<?php

declare(strict_types=1);

namespace CycleBite\Onboarding\CompleteOnboarding;

use App\Http\Controllers\Controller;
use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller for completing onboarding.
 */
final class CompleteOnboardingController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    /**
     * Complete the onboarding process for the authenticated user's tenant.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user === null) {
            return JsonApiError::unauthorized('Authentication required.');
        }

        $command = new CompleteOnboardingCommand(
            tenantId: $user->tenant_id,
            completedBy: (string) $user->id,
        );

        $result = $this->commandBus->dispatch($command);

        if (! $result->isSuccess()) {
            $code = $result->getErrorCode();

            return match ($code) {
                'ONBOARDING_INCOMPLETE' => JsonApiError::unprocessableEntity($result->getError()),
                'ONBOARDING_ALREADY_COMPLETE' => JsonApiError::conflict($result->getError()),
                'TENANT_NOT_FOUND' => JsonApiError::notFound($result->getError()),
                default => JsonApiError::serverError($result->getError()),
            };
        }

        return response()->json([
            'data' => [
                'type' => 'onboarding-completion',
                'id' => $user->tenant_id,
                'attributes' => [
                    'message' => 'Onboarding completed successfully.',
                    'completed_by' => (string) $user->id,
                ],
            ],
        ], 200);
    }
}
