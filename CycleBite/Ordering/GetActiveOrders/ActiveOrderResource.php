<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetActiveOrders;

use App\Http\Resources\JsonApiResource;
use Illuminate\Http\Request;

/**
 * JSON:API resource for active order listing.
 */
class ActiveOrderResource extends JsonApiResource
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
            'customer_id' => $this->resource->customer_id,
            'customer_name' => $this->resource->customer?->name,
            'order_date' => $this->resource->order_date?->format('Y-m-d'),
            'status' => $this->resource->status->value,
            'status_label' => $this->resource->status->label(),
            'total_cents' => $this->resource->total_cents,
            'item_count' => $this->resource->items->count(),
            'has_pending_change' => $this->resource->hasPendingChangeRequest(),
            'created_at' => $this->resource->created_at?->toIso8601String(),
        ];
    }
}
