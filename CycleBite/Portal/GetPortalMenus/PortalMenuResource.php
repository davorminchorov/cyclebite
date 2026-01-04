<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalMenus;

use CycleBite\MenuPlanning\CycleMenu;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * JSON:API resource for portal menu.
 *
 * @mixin CycleMenu
 */
class PortalMenuResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => 'menus',
            'id' => $this->id,
            'attributes' => [
                'name' => $this->name,
                'description' => $this->description,
                'cycle_length_days' => $this->cycle_length_days,
                'start_date' => $this->starts_on?->toDateString(),
                'status' => $this->status->value,
            ],
            'relationships' => [
                'days' => [
                    'data' => $this->menuDays->map(fn ($day) => [
                        'type' => 'menu-days',
                        'id' => $day->id,
                        'attributes' => [
                            'day_number' => $day->day_number,
                            'date' => $day->date?->toDateString(),
                        ],
                        'relationships' => [
                            'items' => [
                                'data' => $day->items->map(fn ($item) => [
                                    'type' => 'menu-items',
                                    'id' => $item->id,
                                    'attributes' => [
                                        'recipe_id' => $item->recipe_id,
                                        'recipe_name' => $item->recipe?->name,
                                        'meal_period_id' => $item->meal_period_id,
                                        'sort_order' => $item->sort_order,
                                        'price_cents' => $item->recipe?->base_price_cents,
                                    ],
                                ]),
                            ],
                        ],
                    ]),
                ],
            ],
        ];
    }
}
