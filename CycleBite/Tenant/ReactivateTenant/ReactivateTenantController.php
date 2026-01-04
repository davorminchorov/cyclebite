<?php

declare(strict_types=1);

namespace CycleBite\Tenant\ReactivateTenant;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for reactivating an archived tenant.
 */
final readonly class ReactivateTenantController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(Request $request, string $tenantId): JsonResponse
    {
        $command = new ReactivateTenantCommand(
            tenantId: $tenantId,
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to reactivate tenant')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'tenants',
                'id' => $result->getValue(),
            ],
        ], Response::HTTP_OK);
    }
}
