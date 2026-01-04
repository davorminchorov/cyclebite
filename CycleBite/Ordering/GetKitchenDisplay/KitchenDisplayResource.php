<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetKitchenDisplay;

use App\Http\Resources\JsonApiResource;
use Illuminate\Http\Request;

/**
 * JSON:API resource for kitchen display order.
 */
class KitchenDisplayResource extends JsonApiResource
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
            'customer_name' => $this->resource->customer?->name,
            'status' => $this->resource->status->value,
            'notes' => $this->resource->notes,
            'has_pending_change' => $this->resource->hasPendingChangeRequest(),
            'change_request' => $this->resource->change_request,
            'items' => $this->resource->items->map(fn ($item) => [
                'id' => $item->id,
                'recipe_name' => $item->recipe?->name,
                'meal_period' => $item->mealPeriod?->name,
                'quantity' => $item->quantity,
                'modifiers' => collect($item->modifiers ?? [])->pluck('name')->toArray(),
            ])->toArray(),
            'created_at' => $this->resource->created_at?->toIso8601String(),
            'minutes_waiting' => $this->resource->created_at?->diffInMinutes(now()),
        ];
    }
}
