<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetActiveOrders;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Ordering\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Handler for GetActiveOrdersQuery.
 */
final readonly class GetActiveOrdersHandler implements QueryHandlerInterface
{
    /**
     * @param  GetActiveOrdersQuery  $query
     * @return LengthAwarePaginator<Order>
     */
    public function handle(QueryInterface $query): LengthAwarePaginator
    {
        $builder = Order::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->active()
            ->with(['customer', 'items', 'items.recipe']);

        // Filter by date
        if ($query->date !== null) {
            $builder->whereDate('order_date', $query->date);
        }

        // Filter by status
        if ($query->status !== null) {
            $builder->where('status', $query->status->value);
        }

        return $builder
            ->orderBy('created_at', 'desc')
            ->paginate(perPage: $query->perPage, page: $query->page);
    }
}
