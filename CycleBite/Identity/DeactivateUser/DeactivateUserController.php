<?php

declare(strict_types=1);

namespace CycleBite\Identity\DeactivateUser;

use App\Http\Resources\JsonApiError;
use App\Models\User;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

/**
 * Controller for deactivating users.
 */
class DeactivateUserController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {
    }

    /**
     * Handle the deactivate user request.
     */
    public function __invoke(DeactivateUserRequest $request, string $userId): JsonResponse
    {
        $currentUser = $request->user();

        if ($currentUser === null) {
            return JsonApiError::unauthorized('Authentication required.');
        }

        if (! $currentUser->role->canManageUsers()) {
            return JsonApiError::forbidden('You do not have permission to manage users.');
        }

        // Verify target user exists and is in same tenant
        $targetUser = User::query()
            ->withoutTenant()
            ->where('id', $userId)
            ->where('tenant_id', $currentUser->tenant_id)
            ->first();

        if ($targetUser === null) {
            return JsonApiError::notFound('User not found.');
        }

        $command = new DeactivateUserCommand(
            userId: $userId,
            reason: $request->validated('reason'),
            deactivatedBy: $currentUser->id,
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::badRequest($result->getError() ?? 'Failed to deactivate user');
        }

        return new JsonResponse([
            'data' => [
                'type' => 'users',
                'id' => $result->getValue()['user_id'],
                'attributes' => [
                    'deactivated' => true,
                ],
            ],
        ]);
    }
}
