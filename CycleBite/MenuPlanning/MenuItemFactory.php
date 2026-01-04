<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\Identity\SnowflakeGenerator;
use CycleBite\Catalog\Recipe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for creating MenuItem instances in tests and seeders.
 *
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<MenuItem>
     */
    protected $model = MenuItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => app(SnowflakeGenerator::class)->generate(),
            'menu_day_id' => MenuDay::factory(),
            'meal_period_id' => MealPeriod::factory(),
            'recipe_id' => Recipe::factory(),
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }

    /**
     * Set the menu day for this item.
     */
    public function forMenuDay(MenuDay|string $menuDay): static
    {
        $menuDayId = $menuDay instanceof MenuDay ? $menuDay->id : $menuDay;

        return $this->state(fn (array $attributes) => [
            'menu_day_id' => $menuDayId,
        ]);
    }

    /**
     * Set the meal period for this item.
     */
    public function forMealPeriod(MealPeriod|string $mealPeriod): static
    {
        $mealPeriodId = $mealPeriod instanceof MealPeriod ? $mealPeriod->id : $mealPeriod;

        return $this->state(fn (array $attributes) => [
            'meal_period_id' => $mealPeriodId,
        ]);
    }

    /**
     * Set the recipe for this item.
     */
    public function withRecipe(Recipe|string $recipe): static
    {
        $recipeId = $recipe instanceof Recipe ? $recipe->id : $recipe;

        return $this->state(fn (array $attributes) => [
            'recipe_id' => $recipeId,
        ]);
    }

    /**
     * Set the sort order.
     */
    public function withSortOrder(int $sortOrder): static
    {
        return $this->state(fn (array $attributes) => [
            'sort_order' => $sortOrder,
        ]);
    }
}
