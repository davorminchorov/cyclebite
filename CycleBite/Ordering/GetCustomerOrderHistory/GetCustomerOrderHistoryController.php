<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetCustomerOrderHistory;

use App\Http\Resources\JsonApiCollection;
use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for getting customer order history.
 */
final readonly class GetCustomerOrderHistoryController
{
    public function __construct(
        private QueryBus $queryBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(Request $request, string $customerId): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $query = new GetCustomerOrderHistoryQuery(
            tenantId: $tenantId,
            customerId: $customerId,
            page: (int) $request->query('page', 1),
            perPage: min((int) $request->query('per_page', 20), 100),
        );

        $orders = $this->queryBus->dispatch($query);

        return JsonApiCollection::collect($orders, CustomerOrderHistoryResource::class)
            ->toResponse(request());
    }
}
