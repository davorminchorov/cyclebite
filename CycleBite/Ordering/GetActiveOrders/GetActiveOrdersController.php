<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetActiveOrders;

use App\Http\Resources\JsonApiCollection;
use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use CycleBite\Ordering\OrderStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for getting active orders.
 */
final readonly class GetActiveOrdersController
{
    public function __construct(
        private QueryBus $queryBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $status = null;
        $statusParam = $request->query('status');
        if (is_string($statusParam)) {
            $status = OrderStatus::tryFrom($statusParam);
        }

        $query = new GetActiveOrdersQuery(
            tenantId: $tenantId,
            date: $request->query('date'),
            status: $status,
            page: (int) $request->query('page', 1),
            perPage: min((int) $request->query('per_page', 20), 100),
        );

        $orders = $this->queryBus->dispatch($query);

        return JsonApiCollection::collect($orders, ActiveOrderResource::class)
            ->toResponse(request());
    }
}
