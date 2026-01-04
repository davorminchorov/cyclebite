<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\ProcessManagers;

use CycleBite\Catalog\Recipe;
use CycleBite\CustomerManagement\Customer;
use CycleBite\CustomerManagement\DietaryConflictDetected;
use CycleBite\MenuPlanning\CycleMenu;
use CycleBite\MenuPlanning\MenuPublished;
use Illuminate\Support\Facades\Log;

/**
 * Process manager that detects dietary conflicts when a menu is published.
 *
 * This listens to MenuPublished events and checks all customers subscribed
 * to that menu for allergen conflicts with recipes in the menu.
 *
 * Note: This runs synchronously during menu publishing to ensure conflicts
 * are detected before the menu goes live.
 */
class DietaryConflictDetector
{
    /**
     * Handle the MenuPublished event.
     *
     * @return array<DietaryConflictDetected>
     */
    public function handle(MenuPublished $event): array
    {
        $cycleMenuId = $event->cycleMenuId;

        // Get the menu with all its items
        $menu = CycleMenu::query()
            ->withoutGlobalScopes()
            ->with(['menuDays.menuItems'])
            ->find($cycleMenuId);

        if ($menu === null) {
            Log::warning('DietaryConflictDetector: Menu not found', [
                'cycle_menu_id' => $cycleMenuId,
            ]);

            return [];
        }

        // Get all customers subscribed to this menu with dietary restrictions
        $customers = Customer::query()
            ->withoutGlobalScopes()
            ->where('cycle_menu_id', $cycleMenuId)
            ->where(function ($query) {
                $query->whereJsonLength('allergens', '>', 0);
            })
            ->get();

        if ($customers->isEmpty()) {
            return [];
        }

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

        // Build a map of allergen to recipes containing that allergen
        $allergenToRecipes = [];
        foreach ($recipes as $recipe) {
            foreach ($recipe->allergens ?? [] as $allergen) {
                $allergenToRecipes[$allergen][] = [
                    'recipe_id' => $recipe->id,
                    'recipe_name' => $recipe->name,
                ];
            }
        }

        // Detect conflicts for each customer
        $detectedConflicts = [];

        foreach ($customers as $customer) {
            $customerAllergens = $customer->allergens ?? [];
            $conflicts = [];

            foreach ($customerAllergens as $allergen) {
                if (isset($allergenToRecipes[$allergen])) {
                    foreach ($allergenToRecipes[$allergen] as $recipeInfo) {
                        $recipeId = $recipeInfo['recipe_id'];

                        if (! isset($conflicts[$recipeId])) {
                            $conflicts[$recipeId] = [
                                'recipe_id' => $recipeId,
                                'recipe_name' => $recipeInfo['recipe_name'],
                                'allergens' => [],
                            ];
                        }

                        $conflicts[$recipeId]['allergens'][] = $allergen;
                    }
                }
            }

            if (! empty($conflicts)) {
                $detectedConflicts[] = new DietaryConflictDetected(
                    customerId: $customer->id,
                    cycleMenuId: $cycleMenuId,
                    conflicts: array_values($conflicts),
                    detectedAt: now()->toIso8601String(),
                );

                Log::info('DietaryConflictDetector: Conflicts detected for customer', [
                    'customer_id' => $customer->id,
                    'cycle_menu_id' => $cycleMenuId,
                    'conflict_count' => count($conflicts),
                ]);
            }
        }

        return $detectedConflicts;
    }

    /**
     * Detect conflicts for a single customer and menu.
     *
     * @return array<array{recipe_id: string, recipe_name: string, allergens: array<string>}>
     */
    public function detectForCustomer(Customer $customer, CycleMenu $menu): array
    {
        $customerAllergens = $customer->allergens ?? [];

        if (empty($customerAllergens)) {
            return [];
        }

        // Get all recipe IDs from the menu
        $menu->loadMissing(['menuDays.menuItems']);

        $recipeIds = $menu->menuDays
            ->flatMap(fn ($day) => $day->menuItems->pluck('recipe_id'))
            ->unique()
            ->toArray();

        // Fetch recipes with their allergens
        $recipes = Recipe::query()
            ->withoutGlobalScopes()
            ->whereIn('id', $recipeIds)
            ->get();

        $conflicts = [];

        foreach ($recipes as $recipe) {
            $recipeAllergens = $recipe->allergens ?? [];
            $matchingAllergens = array_intersect($customerAllergens, $recipeAllergens);

            if (! empty($matchingAllergens)) {
                $conflicts[] = [
                    'recipe_id' => $recipe->id,
                    'recipe_name' => $recipe->name,
                    'allergens' => array_values($matchingAllergens),
                ];
            }
        }

        return $conflicts;
    }
}
