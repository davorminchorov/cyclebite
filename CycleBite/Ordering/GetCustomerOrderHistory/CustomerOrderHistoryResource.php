<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetCustomerOrderHistory;

use App\Http\Resources\JsonApiResource;
use Illuminate\Http\Request;

/**
 * JSON:API resource for customer order history.
 */
class CustomerOrderHistoryResource extends JsonApiResource
{
    /**
     * Get the resource type.
     */
    protected function resourceType(): string
    {
        return 'orders';
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    protected function resourceAttributes(Request $request): array
    {
        return [
            'order_date' => $this->resource->order_date?->format('Y-m-d'),
            'status' => $this->resource->status->value,
            'status_label' => $this->resource->status->label(),
            'total_cents' => $this->resource->total_cents,
            'item_count' => $this->resource->items->count(),
            'items_summary' => $this->resource->items->take(3)->map(fn ($item) => [
                'recipe_name' => $item->recipe?->name,
                'quantity' => $item->quantity,
            ])->toArray(),
            'created_at' => $this->resource->created_at?->toIso8601String(),
            'completed_at' => $this->resource->completed_at?->toIso8601String(),
        ];
    }
}
