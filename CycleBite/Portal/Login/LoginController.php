<?php

declare(strict_types=1);

namespace CycleBite\Portal\Login;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for customer portal login.
 */
class LoginController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(LoginRequest $request, string $tenantId): JsonResponse
    {
        $command = new LoginCommand(
            tenantId: $tenantId,
            email: $request->validated('email'),
            password: $request->validated('password'),
            ipAddress: $request->ip(),
            userAgent: $request->userAgent(),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return response()->json([
                'errors' => [
                    [
                        'status' => '401',
                        'title' => 'Authentication Failed',
                        'detail' => $result->getError(),
                    ],
                ],
            ], 401);
        }

        $data = $result->getValue();

        return response()->json([
            'data' => [
                'type' => 'auth',
                'attributes' => [
                    'customer_id' => $data['customer_id'],
                    'token' => $data['token'],
                    'expires_at' => $data['expires_at'],
                ],
            ],
        ]);
    }
}
