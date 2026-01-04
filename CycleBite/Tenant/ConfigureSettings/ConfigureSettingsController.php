<?php

declare(strict_types=1);

namespace CycleBite\Tenant\ConfigureSettings;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for configuring tenant settings.
 */
final readonly class ConfigureSettingsController
{
    public function __construct(
        private CommandBus $commandBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(ConfigureSettingsRequest $request): JsonResponse
    {
        $command = new ConfigureSettingsCommand(
            tenantId: $this->tenantContext->getTenantId(),
            timezone: $request->validated('timezone'),
            locale: $request->validated('locale'),
            settings: $request->validated('settings', []),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to configure settings')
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
