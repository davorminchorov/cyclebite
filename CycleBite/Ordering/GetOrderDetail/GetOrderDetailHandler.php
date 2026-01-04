<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetOrderDetail;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Ordering\Order;

/**
 * Handler for GetOrderDetailQuery.
 */
final readonly class GetOrderDetailHandler implements QueryHandlerInterface
{
    /**
     * @param  GetOrderDetailQuery  $query
     */
    public function handle(QueryInterface $query): ?Order
    {
        return Order::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->with(['customer', 'items', 'items.recipe', 'items.mealPeriod'])
            ->find($query->orderId);
    }
}
