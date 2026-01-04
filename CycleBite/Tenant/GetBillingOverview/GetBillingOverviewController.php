<?php

declare(strict_types=1);

namespace CycleBite\Tenant\GetBillingOverview;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for getting tenant billing overview.
 */
final readonly class GetBillingOverviewController
{
    public function __construct(
        private QueryBus $queryBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(): JsonResponse|BillingOverviewResource
    {
        $query = new GetBillingOverviewQuery(
            tenantId: $this->tenantContext->getTenantId(),
        );

        $billingData = $this->queryBus->ask($query);

        if ($billingData === null) {
            return JsonApiError::fromMessage('Tenant not found')
                ->toResponse()
                ->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        return new BillingOverviewResource($billingData);
    }
}
