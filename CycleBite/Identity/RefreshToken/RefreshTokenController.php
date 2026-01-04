<?php

declare(strict_types=1);

namespace CycleBite\Identity\RefreshToken;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Controller for refreshing authentication tokens.
 */
class RefreshTokenController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {
    }

    /**
     * Handle the token refresh request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user === null) {
            return JsonApiError::unauthorized('Not authenticated.');
        }

        $command = new RefreshTokenCommand(userId: $user->id);

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::unauthorized($result->getError() ?? 'Token refresh failed');
        }

        $data = $result->getValue();

        return new JsonResponse([
            'data' => [
                'type' => 'auth',
                'id' => $user->id,
                'attributes' => [
                    'token' => $data['token'],
                    'expires_at' => $data['expires_at'],
                ],
            ],
        ]);
    }
}
