<?php

declare(strict_types=1);

namespace CycleBite\Tenant\GetTenantSettings;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for getting tenant settings.
 */
final readonly class GetTenantSettingsController
{
    public function __construct(
        private QueryBus $queryBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(): JsonResponse|TenantSettingsResource
    {
        $query = new GetTenantSettingsQuery(
            tenantId: $this->tenantContext->getTenantId(),
        );

        $tenant = $this->queryBus->ask($query);

        if ($tenant === null) {
            return JsonApiError::fromMessage('Tenant not found')
                ->toResponse()
                ->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        return new TenantSettingsResource($tenant);
    }
}
