<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetKitchenDisplay;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Ordering\Order;
use CycleBite\Ordering\OrderStatus;
use Illuminate\Database\Eloquent\Collection;

/**
 * Handler for GetKitchenDisplayQuery.
 *
 * Returns orders grouped by status for kitchen display.
 */
final readonly class GetKitchenDisplayHandler implements QueryHandlerInterface
{
    /**
     * @param  GetKitchenDisplayQuery  $query
     * @return array<string, Collection<int, Order>>
     */
    public function handle(QueryInterface $query): array
    {
        $date = $query->date ?? now()->format('Y-m-d');

        $orders = Order::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->whereDate('order_date', $date)
            ->whereIn('status', [
                OrderStatus::Placed->value,
                OrderStatus::Confirmed->value,
                OrderStatus::InPreparation->value,
                OrderStatus::Ready->value,
            ])
            ->with(['customer', 'items', 'items.recipe', 'items.mealPeriod'])
            ->orderBy('created_at', 'asc')
            ->get();

        return [
            'placed' => $orders->filter(fn ($o) => $o->status === OrderStatus::Placed),
            'confirmed' => $orders->filter(fn ($o) => $o->status === OrderStatus::Confirmed),
            'in_preparation' => $orders->filter(fn ($o) => $o->status === OrderStatus::InPreparation),
            'ready' => $orders->filter(fn ($o) => $o->status === OrderStatus::Ready),
        ];
    }
}
