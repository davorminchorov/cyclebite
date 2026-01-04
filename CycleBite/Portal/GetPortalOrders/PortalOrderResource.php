<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalOrders;

use CycleBite\Ordering\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * JSON:API resource for portal order.
 *
 * @mixin Order
 */
class PortalOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => 'orders',
            'id' => $this->id,
            'attributes' => [
                'order_date' => $this->order_date?->toDateString(),
                'status' => $this->status->value,
                'subtotal_cents' => $this->subtotal_cents,
                'total_cents' => $this->total_cents,
                'notes' => $this->notes,
                'created_at' => $this->created_at?->toIso8601String(),
                'updated_at' => $this->updated_at?->toIso8601String(),
            ],
            'relationships' => [
                'items' => [
                    'data' => $this->items->map(fn ($item) => [
                        'type' => 'order-items',
                        'id' => $item->id,
                        'attributes' => [
                            'recipe_id' => $item->recipe_id,
                            'recipe_name' => $item->recipe?->name,
                            'quantity' => $item->quantity,
                            'unit_price_cents' => $item->unit_price_cents,
                            'modifier_adjustments_cents' => $item->modifier_adjustments_cents,
                            'line_total_cents' => $item->line_total_cents,
                            'modifiers' => $item->modifiers,
                        ],
                    ]),
                ],
            ],
        ];
    }
}
