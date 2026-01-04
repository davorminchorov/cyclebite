<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetCycleMenuDetail;

use App\Http\Resources\JsonApiResource;

/**
 * JSON:API resource for cycle menu details.
 */
class CycleMenuResource extends JsonApiResource
{
    /**
     * Get the resource type.
     */
    public function type(): string
    {
        return 'cycle-menus';
    }

    /**
     * Get the resource ID.
     */
    public function id(): string
    {
        return $this->resource->id;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function attributes(): array
    {
        return [
            'name' => $this->resource->name,
            'description' => $this->resource->description,
            'status' => $this->resource->status->value,
            'cycle_length_days' => $this->resource->cycle_length_days,
            'pause_behavior' => $this->resource->pause_behavior->value,
            'start_date' => $this->resource->start_date?->toDateString(),
            'current_day_position' => $this->resource->current_day_position,
            'paused_at' => $this->resource->paused_at?->toIso8601String(),
            'created_by' => $this->resource->created_by,
            'created_at' => $this->resource->created_at?->toIso8601String(),
            'updated_at' => $this->resource->updated_at?->toIso8601String(),
        ];
    }

    /**
     * Get the relationships for the resource.
     *
     * @return array<string, mixed>
     */
    public function relationships(): array
    {
        return [
            'menu_days' => [
                'data' => $this->resource->menuDays->map(fn ($day) => [
                    'type' => 'menu-days',
                    'id' => $day->id,
                ])->all(),
            ],
        ];
    }

    /**
     * Get the included resources.
     *
     * @return array<int, array<string, mixed>>
     */
    public function included(): array
    {
        $included = [];

        foreach ($this->resource->menuDays as $day) {
            $included[] = [
                'type' => 'menu-days',
                'id' => $day->id,
                'attributes' => [
                    'day_number' => $day->day_number,
                    'label' => $day->label,
                ],
                'relationships' => [
                    'meal_period' => [
                        'data' => $day->mealPeriod ? [
                            'type' => 'meal-periods',
                            'id' => $day->mealPeriod->id,
                        ] : null,
                    ],
                    'menu_items' => [
                        'data' => $day->menuItems->map(fn ($item) => [
                            'type' => 'menu-items',
                            'id' => $item->id,
                        ])->all(),
                    ],
                ],
            ];

            if ($day->mealPeriod && ! in_array($day->mealPeriod->id, array_column($included, 'id'))) {
                $included[] = [
                    'type' => 'meal-periods',
                    'id' => $day->mealPeriod->id,
                    'attributes' => [
                        'name' => $day->mealPeriod->name,
                        'start_time' => $day->mealPeriod->start_time,
                        'end_time' => $day->mealPeriod->end_time,
                        'sort_order' => $day->mealPeriod->sort_order,
                    ],
                ];
            }

            foreach ($day->menuItems as $item) {
                $included[] = [
                    'type' => 'menu-items',
                    'id' => $item->id,
                    'attributes' => [
                        'slot_label' => $item->slot_label,
                        'slot_type' => $item->slot_type,
                        'sort_order' => $item->sort_order,
                        'notes' => $item->notes,
                    ],
                    'relationships' => [
                        'recipe' => [
                            'data' => $item->recipe ? [
                                'type' => 'recipes',
                                'id' => $item->recipe->id,
                            ] : null,
                        ],
                    ],
                ];

                if ($item->recipe) {
                    $included[] = [
                        'type' => 'recipes',
                        'id' => $item->recipe->id,
                        'attributes' => [
                            'name' => $item->recipe->name,
                            'description' => $item->recipe->description,
                        ],
                    ];
                }
            }
        }

        return $included;
    }
}
