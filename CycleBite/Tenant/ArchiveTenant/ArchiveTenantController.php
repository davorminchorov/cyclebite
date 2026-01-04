<?php

declare(strict_types=1);

namespace CycleBite\Tenant\ArchiveTenant;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for archiving a tenant.
 */
final readonly class ArchiveTenantController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(ArchiveTenantRequest $request, string $tenantId): JsonResponse
    {
        $command = new ArchiveTenantCommand(
            tenantId: $tenantId,
            reason: $request->validated('reason'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to archive tenant')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
