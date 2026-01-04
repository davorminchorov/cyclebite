<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\Identity\SnowflakeGenerator;
use CycleBite\Tenant\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for creating Category instances in tests and seeders.
 *
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Category>
     */
    protected $model = Category::class;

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
            'name' => fake()->randomElement([
                'Breakfast',
                'Lunch',
                'Dinner',
                'Appetizers',
                'Main Course',
                'Desserts',
                'Beverages',
                'Salads',
                'Soups',
                'Sides',
            ]),
            'description' => fake()->optional(0.7)->sentence(),
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }

    /**
     * Set the tenant for the category.
     */
    public function forTenant(Tenant|string $tenant): static
    {
        $tenantId = $tenant instanceof Tenant ? $tenant->id : $tenant;

        return $this->state(fn (array $attributes) => [
            'tenant_id' => $tenantId,
        ]);
    }

    /**
     * Set the sort order for the category.
     */
    public function withSortOrder(int $sortOrder): static
    {
        return $this->state(fn (array $attributes) => [
            'sort_order' => $sortOrder,
        ]);
    }

    /**
     * Set a specific name for the category.
     */
    public function withName(string $name): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => $name,
        ]);
    }

    /**
     * Mark the category as deleted.
     */
    public function deleted(): static
    {
        return $this->state(fn (array $attributes) => [
            'deleted_at' => now(),
        ]);
    }
}
