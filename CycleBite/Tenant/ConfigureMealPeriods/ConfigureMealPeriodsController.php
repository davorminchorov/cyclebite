<?php

declare(strict_types=1);

namespace CycleBite\Tenant\ConfigureMealPeriods;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for configuring meal periods.
 */
final readonly class ConfigureMealPeriodsController
{
    public function __construct(
        private CommandBus $commandBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(ConfigureMealPeriodsRequest $request): JsonResponse
    {
        $command = new ConfigureMealPeriodsCommand(
            tenantId: $this->tenantContext->getTenantId(),
            mealPeriods: $request->validated('meal_periods'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to configure meal periods')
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
