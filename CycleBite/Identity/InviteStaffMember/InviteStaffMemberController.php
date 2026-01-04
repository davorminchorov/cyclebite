<?php

declare(strict_types=1);

namespace CycleBite\Identity\InviteStaffMember;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use CycleBite\Identity\UserRole;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

/**
 * Controller for inviting staff members.
 */
class InviteStaffMemberController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {
    }

    /**
     * Handle the invite staff member request.
     */
    public function __invoke(InviteStaffMemberRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($user === null || $user->tenant_id === null) {
            return JsonApiError::unauthorized('Authentication required.');
        }

        if (! $user->role->canInviteUsers()) {
            return JsonApiError::forbidden('You do not have permission to invite users.');
        }

        $command = new InviteStaffMemberCommand(
            tenantId: $user->tenant_id,
            email: $request->validated('email'),
            name: $request->validated('name'),
            role: UserRole::from($request->validated('role')),
            invitedBy: $user->id,
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::unprocessableEntity($result->getError() ?? 'Failed to invite user');
        }

        $data = $result->getValue();

        return new JsonResponse([
            'data' => [
                'type' => 'users',
                'id' => $data['user_id'],
                'attributes' => [
                    'invitation_sent' => true,
                ],
            ],
        ], 201);
    }
}
