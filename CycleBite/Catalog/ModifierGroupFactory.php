<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\Identity\SnowflakeGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for creating ModifierGroup instances in tests and seeders.
 *
 * @extends Factory<ModifierGroup>
 */
class ModifierGroupFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<ModifierGroup>
     */
    protected $model = ModifierGroup::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => app(SnowflakeGenerator::class)->generate(),
            'recipe_id' => Recipe::factory(),
            'name' => fake()->randomElement([
                'Size',
                'Protein',
                'Toppings',
                'Sides',
                'Sauce',
                'Cooking Style',
                'Bread Type',
                'Temperature',
            ]),
            'is_required' => true,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }

    /**
     * Set the recipe for this modifier group.
     */
    public function forRecipe(Recipe|string $recipe): static
    {
        $recipeId = $recipe instanceof Recipe ? $recipe->id : $recipe;

        return $this->state(fn (array $attributes) => [
            'recipe_id' => $recipeId,
        ]);
    }

    /**
     * Make the modifier group optional.
     */
    public function optional(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_required' => false,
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
