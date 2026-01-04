<?php

declare(strict_types=1);

namespace CycleBite\Identity\AssignRole;

use App\Http\Resources\JsonApiError;
use App\Models\User;
use App\Support\Bus\CommandBus;
use CycleBite\Identity\UserRole;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

/**
 * Controller for assigning roles to users.
 */
class AssignRoleController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {
    }

    /**
     * Handle the assign role request.
     */
    public function __invoke(AssignRoleRequest $request, string $userId): JsonResponse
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

        $command = new AssignRoleCommand(
            userId: $userId,
            role: UserRole::from($request->validated('role')),
            assignedBy: $currentUser->id,
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::badRequest($result->getError() ?? 'Failed to assign role');
        }

        $data = $result->getValue();

        return new JsonResponse([
            'data' => [
                'type' => 'users',
                'id' => $data['user_id'],
                'attributes' => [
                    'role' => $data['role'],
                ],
            ],
        ]);
    }
}
