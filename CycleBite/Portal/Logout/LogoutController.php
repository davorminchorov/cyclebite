<?php

declare(strict_types=1);

namespace CycleBite\Portal\Logout;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use CycleBite\CustomerManagement\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller for customer portal logout.
 */
class LogoutController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('sanctum');

        if ($customer === null) {
            return response()->json([
                'errors' => [
                    [
                        'status' => '401',
                        'title' => 'Unauthorized',
                        'detail' => 'Not authenticated.',
                    ],
                ],
            ], 401);
        }

        $command = new LogoutCommand(
            customerId: $customer->id,
            tenantId: $customer->tenant_id,
        );

        $this->commandBus->dispatch($command);

        return response()->json([
            'data' => [
                'type' => 'auth',
                'attributes' => [
                    'message' => 'Successfully logged out.',
                ],
            ],
        ]);
    }
}
