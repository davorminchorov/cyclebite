<?php

declare(strict_types=1);

namespace CycleBite\Portal\Register;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for customer portal registration.
 */
class RegisterController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(RegisterRequest $request, string $tenantId): JsonResponse
    {
        $command = new RegisterCommand(
            tenantId: $tenantId,
            email: $request->validated('email'),
            password: $request->validated('password'),
            name: $request->validated('name'),
            phone: $request->validated('phone'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return response()->json([
                'errors' => [
                    [
                        'status' => '422',
                        'title' => 'Registration Failed',
                        'detail' => $result->getError(),
                    ],
                ],
            ], 422);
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
        ], 201);
    }
}
