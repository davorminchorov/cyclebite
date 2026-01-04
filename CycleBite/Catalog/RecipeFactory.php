<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\Identity\SnowflakeGenerator;
use CycleBite\Tenant\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for creating Recipe instances in tests and seeders.
 *
 * @extends Factory<Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Recipe>
     */
    protected $model = Recipe::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => app(SnowflakeGenerator::class)->generate(),
            'tenant_id' => Tenant::factory(),
            'category_id' => Category::factory(),
            'name' => fake()->randomElement([
                'Grilled Chicken Breast',
                'Caesar Salad',
                'Vegetable Stir Fry',
                'Pasta Primavera',
                'Beef Tacos',
                'Salmon Teriyaki',
                'Greek Yogurt Parfait',
                'Turkey Sandwich',
                'Quinoa Bowl',
                'Mushroom Risotto',
            ]),
            'description' => fake()->optional(0.8)->paragraph(),
            'base_price_cents' => fake()->numberBetween(500, 2500),
            'currency' => 'USD',
            'allergens' => fake()->optional(0.5)->randomElements(
                ['gluten', 'dairy', 'nuts', 'eggs', 'soy', 'shellfish', 'fish'],
                fake()->numberBetween(0, 3)
            ),
            'dietary_patterns' => fake()->optional(0.5)->randomElements(
                ['vegetarian', 'vegan', 'keto', 'paleo', 'halal', 'kosher', 'gluten-free'],
                fake()->numberBetween(0, 2)
            ),
            'nutritional_data' => null,
            'original_image_path' => null,
            'image_paths' => null,
        ];
    }

    /**
     * Set the tenant for the recipe.
     */
    public function forTenant(Tenant|string $tenant): static
    {
        $tenantId = $tenant instanceof Tenant ? $tenant->id : $tenant;

        return $this->state(fn (array $attributes) => [
            'tenant_id' => $tenantId,
        ]);
    }

    /**
     * Set the category for the recipe.
     */
    public function inCategory(Category|string $category): static
    {
        $categoryId = $category instanceof Category ? $category->id : $category;

        return $this->state(fn (array $attributes) => [
            'category_id' => $categoryId,
        ]);
    }

    /**
     * Set a specific price in cents.
     */
    public function withPrice(int $priceCents, string $currency = 'USD'): static
    {
        return $this->state(fn (array $attributes) => [
            'base_price_cents' => $priceCents,
            'currency' => $currency,
        ]);
    }

    /**
     * Set allergens for the recipe.
     *
     * @param array<string> $allergens
     */
    public function withAllergens(array $allergens): static
    {
        return $this->state(fn (array $attributes) => [
            'allergens' => $allergens,
        ]);
    }

    /**
     * Set dietary patterns for the recipe.
     *
     * @param array<string> $patterns
     */
    public function withDietaryPatterns(array $patterns): static
    {
        return $this->state(fn (array $attributes) => [
            'dietary_patterns' => $patterns,
        ]);
    }

    /**
     * Set nutritional data for the recipe.
     */
    public function withNutritionalData(
        ?int $calories = null,
        ?float $proteinGrams = null,
        ?float $carbsGrams = null,
        ?float $fatGrams = null,
        ?float $fiberGrams = null,
        ?int $sodiumMg = null,
    ): static {
        return $this->state(fn (array $attributes) => [
            'nutritional_data' => array_filter([
                'calories' => $calories ?? fake()->numberBetween(100, 800),
                'protein_grams' => $proteinGrams ?? fake()->randomFloat(1, 5, 50),
                'carbs_grams' => $carbsGrams ?? fake()->randomFloat(1, 10, 80),
                'fat_grams' => $fatGrams ?? fake()->randomFloat(1, 2, 40),
                'fiber_grams' => $fiberGrams ?? fake()->randomFloat(1, 0, 15),
                'sodium_mg' => $sodiumMg ?? fake()->numberBetween(50, 1500),
            ], fn ($v) => $v !== null),
        ]);
    }

    /**
     * Configure as a vegetarian recipe.
     */
    public function vegetarian(): static
    {
        return $this->state(fn (array $attributes) => [
            'dietary_patterns' => array_unique(array_merge(
                $attributes['dietary_patterns'] ?? [],
                ['vegetarian']
            )),
        ]);
    }

    /**
     * Configure as a vegan recipe.
     */
    public function vegan(): static
    {
        return $this->state(fn (array $attributes) => [
            'dietary_patterns' => array_unique(array_merge(
                $attributes['dietary_patterns'] ?? [],
                ['vegan', 'vegetarian']
            )),
            'allergens' => array_diff(
                $attributes['allergens'] ?? [],
                ['dairy', 'eggs']
            ),
        ]);
    }

    /**
     * Configure as gluten-free.
     */
    public function glutenFree(): static
    {
        return $this->state(fn (array $attributes) => [
            'dietary_patterns' => array_unique(array_merge(
                $attributes['dietary_patterns'] ?? [],
                ['gluten-free']
            )),
            'allergens' => array_diff(
                $attributes['allergens'] ?? [],
                ['gluten']
            ),
        ]);
    }

    /**
     * Mark the recipe as deleted.
     */
    public function deleted(): static
    {
        return $this->state(fn (array $attributes) => [
            'deleted_at' => now(),
        ]);
    }
}
