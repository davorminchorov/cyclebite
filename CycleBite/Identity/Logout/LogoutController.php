<?php

declare(strict_types=1);

namespace CycleBite\Identity\Logout;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Controller for user logout.
 */
class LogoutController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {
    }

    /**
     * Handle the logout request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user === null) {
            return JsonApiError::unauthorized('Not authenticated.');
        }

        $command = new LogoutCommand(userId: $user->id);

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::serverError($result->getError() ?? 'Logout failed');
        }

        return new JsonResponse([
            'data' => [
                'type' => 'auth',
                'attributes' => [
                    'logged_out' => true,
                ],
            ],
        ]);
    }
}
