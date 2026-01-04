<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerMenuView;

use App\Http\Resources\JsonApiResource;

/**
 * JSON:API resource for customer menu view with conflict indicators.
 */
class CustomerMenuViewResource extends JsonApiResource
{
    /**
     * Get the resource type.
     */
    public function type(): string
    {
        return 'customer-menu-views';
    }

    /**
     * Get the resource ID.
     */
    public function id(): string
    {
        return $this->resource['customer']->id;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function attributes(): array
    {
        $customer = $this->resource['customer'];
        $menu = $this->resource['menu'];
        $conflicts = $this->resource['conflicts'];

        $menuData = null;

        if ($menu !== null) {
            $menuDays = [];

            foreach ($menu->menuDays as $day) {
                $items = [];

                foreach ($day->menuItems as $item) {
                    $hasConflict = isset($conflicts[$item->recipe_id]);

                    $items[] = [
                        'id' => $item->id,
                        'recipe_id' => $item->recipe_id,
                        'recipe_name' => $item->recipe_name,
                        'meal_period_id' => $item->meal_period_id,
                        'sort_order' => $item->sort_order,
                        'has_dietary_conflict' => $hasConflict,
                        'conflicting_allergens' => $hasConflict ? $conflicts[$item->recipe_id] : [],
                    ];
                }

                $menuDays[] = [
                    'id' => $day->id,
                    'day_number' => $day->day_number,
                    'items' => $items,
                ];
            }

            $menuData = [
                'id' => $menu->id,
                'name' => $menu->name,
                'description' => $menu->description,
                'cycle_length' => $menu->cycle_length,
                'status' => $menu->status,
                'days' => $menuDays,
            ];
        }

        return [
            'customer_name' => $customer->name,
            'customer_allergens' => $customer->allergens ?? [],
            'customer_dietary_patterns' => $customer->dietary_patterns ?? [],
            'menu' => $menuData,
            'has_conflicts' => count($conflicts) > 0,
            'conflict_count' => count($conflicts),
        ];
    }
}
