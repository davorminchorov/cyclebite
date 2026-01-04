<?php

declare(strict_types=1);

namespace CycleBite\Tenant\GetTenantDashboard;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for getting tenant dashboard.
 */
final readonly class GetTenantDashboardController
{
    public function __construct(
        private QueryBus $queryBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(): JsonResponse|TenantDashboardResource
    {
        $query = new GetTenantDashboardQuery(
            tenantId: $this->tenantContext->getTenantId(),
        );

        $dashboardData = $this->queryBus->ask($query);

        if ($dashboardData === null) {
            return JsonApiError::fromMessage('Tenant not found')
                ->toResponse()
                ->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        return new TenantDashboardResource($dashboardData);
    }
}
