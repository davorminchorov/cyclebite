<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalOrders;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Ordering\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Handler for GetPortalOrdersQuery.
 */
final readonly class GetPortalOrdersHandler implements QueryHandlerInterface
{
    /**
     * @param GetPortalOrdersQuery $query
     * @return LengthAwarePaginator<Order>
     */
    public function handle(QueryInterface $query): LengthAwarePaginator
    {
        return Order::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->where('customer_id', $query->customerId)
            ->with(['items.recipe'])
            ->orderBy('created_at', 'desc')
            ->paginate(
                perPage: $query->perPage,
                page: $query->page,
            );
    }
}
