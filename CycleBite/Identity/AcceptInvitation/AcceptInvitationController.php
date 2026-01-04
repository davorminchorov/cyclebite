<?php

declare(strict_types=1);

namespace CycleBite\Identity\AcceptInvitation;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

/**
 * Controller for accepting invitations.
 */
class AcceptInvitationController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {
    }

    /**
     * Handle the accept invitation request.
     */
    public function __invoke(AcceptInvitationRequest $request): JsonResponse
    {
        $command = new AcceptInvitationCommand(
            invitationToken: $request->validated('token'),
            password: $request->validated('password'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::badRequest($result->getError() ?? 'Failed to accept invitation');
        }

        return new JsonResponse([
            'data' => [
                'type' => 'users',
                'id' => $result->getValue()['user_id'],
                'attributes' => [
                    'registered' => true,
                ],
            ],
        ]);
    }
}
