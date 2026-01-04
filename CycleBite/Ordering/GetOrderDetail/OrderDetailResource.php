<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetOrderDetail;

use App\Http\Resources\JsonApiResource;
use Illuminate\Http\Request;

/**
 * JSON:API resource for order detail.
 */
class OrderDetailResource extends JsonApiResource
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
            'cycle_menu_id' => $this->resource->cycle_menu_id,
            'order_date' => $this->resource->order_date?->format('Y-m-d'),
            'status' => $this->resource->status->value,
            'status_label' => $this->resource->status->label(),
            'subtotal_cents' => $this->resource->subtotal_cents,
            'total_cents' => $this->resource->total_cents,
            'notes' => $this->resource->notes,
            'change_request' => $this->resource->change_request,
            'change_request_status' => $this->resource->change_request_status?->value,
            'items' => $this->resource->items->map(fn ($item) => [
                'id' => $item->id,
                'recipe_id' => $item->recipe_id,
                'recipe_name' => $item->recipe?->name,
                'meal_period_id' => $item->meal_period_id,
                'meal_period_name' => $item->mealPeriod?->name,
                'quantity' => $item->quantity,
                'unit_price_cents' => $item->unit_price_cents,
                'modifiers' => $item->modifiers,
                'modifier_adjustments_cents' => $item->modifier_adjustments_cents,
                'line_total_cents' => $item->line_total_cents,
            ])->toArray(),
            'confirmed_at' => $this->resource->confirmed_at?->toIso8601String(),
            'preparation_started_at' => $this->resource->preparation_started_at?->toIso8601String(),
            'ready_at' => $this->resource->ready_at?->toIso8601String(),
            'delivered_at' => $this->resource->delivered_at?->toIso8601String(),
            'completed_at' => $this->resource->completed_at?->toIso8601String(),
            'cancelled_at' => $this->resource->cancelled_at?->toIso8601String(),
            'cancellation_reason' => $this->resource->cancellation_reason,
            'created_at' => $this->resource->created_at?->toIso8601String(),
            'updated_at' => $this->resource->updated_at?->toIso8601String(),
        ];
    }
}
