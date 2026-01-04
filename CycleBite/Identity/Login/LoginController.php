<?php

declare(strict_types=1);

namespace CycleBite\Identity\Login;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

/**
 * Controller for user login.
 */
class LoginController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {
    }

    /**
     * Handle the login request.
     */
    public function __invoke(LoginRequest $request): JsonResponse
    {
        $command = new LoginCommand(
            email: $request->validated('email'),
            password: $request->validated('password'),
            ipAddress: $request->ip() ?? 'unknown',
            userAgent: $request->userAgent() ?? 'unknown',
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::unauthorized($result->getError() ?? 'Authentication failed');
        }

        $data = $result->getValue();

        return new JsonResponse([
            'data' => [
                'type' => 'auth',
                'id' => $data['user_id'],
                'attributes' => [
                    'token' => $data['token'],
                    'expires_at' => $data['expires_at'],
                    'tenant_id' => $data['tenant_id'],
                ],
            ],
        ]);
    }
}
