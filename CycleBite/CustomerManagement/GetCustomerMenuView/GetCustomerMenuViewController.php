<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerMenuView;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for getting a customer's menu view with dietary conflicts.
 */
final readonly class GetCustomerMenuViewController
{
    public function __construct(
        private QueryBus $queryBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(string $customerId): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $query = new GetCustomerMenuViewQuery(
            customerId: $customerId,
            tenantId: $tenantId,
        );

        $result = $this->queryBus->dispatch($query);

        if ($result === null) {
            return JsonApiError::fromMessage('Customer not found')
                ->toResponse()
                ->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        return CustomerMenuViewResource::make($result)->toResponse();
    }
}
