<?php

declare(strict_types=1);

namespace CycleBite\Identity\Register;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

/**
 * Controller for user registration.
 */
class RegisterController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    /**
     * Handle the registration request.
     */
    public function __invoke(RegisterRequest $request): JsonResponse
    {
        $command = new RegisterCommand(
            name: $request->validated('name'),
            email: $request->validated('email'),
            password: $request->validated('password'),
            ipAddress: $request->ip() ?? 'unknown',
            userAgent: $request->userAgent() ?? 'unknown',
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::unprocessableEntity($result->getError() ?? 'Registration failed');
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
        ], 201);
    }
}
