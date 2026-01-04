<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerMenuView;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Catalog\Recipe;
use CycleBite\CustomerManagement\Customer;
use CycleBite\MenuPlanning\CycleMenu;

/**
 * Handler for GetCustomerMenuViewQuery.
 *
 * Returns the customer's subscribed menu with conflict indicators
 * for recipes that contain allergens the customer has listed.
 */
final readonly class GetCustomerMenuViewHandler implements QueryHandlerInterface
{
    /**
     * @param  GetCustomerMenuViewQuery  $query
     * @return array{customer: Customer|null, menu: CycleMenu|null, conflicts: array<string, array<string>>}|null
     */
    public function handle(QueryInterface $query): ?array
    {
        $customer = Customer::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->where('id', $query->customerId)
            ->first();

        if ($customer === null) {
            return null;
        }

        if ($customer->cycle_menu_id === null) {
            return [
                'customer' => $customer,
                'menu' => null,
                'conflicts' => [],
            ];
        }

        $menu = CycleMenu::query()
            ->withoutGlobalScopes()
            ->with(['menuDays.menuItems'])
            ->where('id', $customer->cycle_menu_id)
            ->first();

        if ($menu === null) {
            return [
                'customer' => $customer,
                'menu' => null,
                'conflicts' => [],
            ];
        }

        // Detect dietary conflicts
        $customerAllergens = $customer->allergens ?? [];
        $conflicts = [];

        if (! empty($customerAllergens)) {
            // Get all recipe IDs from the menu
            $recipeIds = $menu->menuDays
                ->flatMap(fn ($day) => $day->menuItems->pluck('recipe_id'))
                ->unique()
                ->toArray();

            // Fetch recipes with their allergens
            $recipes = Recipe::query()
                ->withoutGlobalScopes()
                ->whereIn('id', $recipeIds)
                ->get()
                ->keyBy('id');

            // Check each menu item for conflicts
            foreach ($menu->menuDays as $day) {
                foreach ($day->menuItems as $item) {
                    $recipe = $recipes[$item->recipe_id] ?? null;

                    if ($recipe === null) {
                        continue;
                    }

                    $recipeAllergens = $recipe->allergens ?? [];
                    $conflictingAllergens = array_intersect($customerAllergens, $recipeAllergens);

                    if (! empty($conflictingAllergens)) {
                        $conflicts[$item->recipe_id] = array_values($conflictingAllergens);
                    }
                }
            }
        }

        return [
            'customer' => $customer,
            'menu' => $menu,
            'conflicts' => $conflicts,
        ];
    }
}
