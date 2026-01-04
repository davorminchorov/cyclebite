<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\Identity\SnowflakeGenerator;
use CycleBite\Tenant\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for creating MealPeriod instances in tests and seeders.
 *
 * @extends Factory<MealPeriod>
 */
class MealPeriodFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<MealPeriod>
     */
    protected $model = MealPeriod::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $mealPeriods = [
            ['name' => 'Breakfast', 'sort_order' => 1],
            ['name' => 'Morning Snack', 'sort_order' => 2],
            ['name' => 'Lunch', 'sort_order' => 3],
            ['name' => 'Afternoon Snack', 'sort_order' => 4],
            ['name' => 'Dinner', 'sort_order' => 5],
            ['name' => 'Evening Snack', 'sort_order' => 6],
        ];

        $selected = fake()->randomElement($mealPeriods);

        return [
            'id' => app(SnowflakeGenerator::class)->generate(),
            'tenant_id' => Tenant::factory(),
            'name' => $selected['name'],
            'sort_order' => $selected['sort_order'],
            'translations' => null,
        ];
    }

    /**
     * Set the tenant for the meal period.
     */
    public function forTenant(Tenant|string $tenant): static
    {
        $tenantId = $tenant instanceof Tenant ? $tenant->id : $tenant;

        return $this->state(fn (array $attributes) => [
            'tenant_id' => $tenantId,
        ]);
    }

    /**
     * Create a breakfast meal period.
     */
    public function breakfast(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Breakfast',
            'sort_order' => 1,
        ]);
    }

    /**
     * Create a lunch meal period.
     */
    public function lunch(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Lunch',
            'sort_order' => 3,
        ]);
    }

    /**
     * Create a dinner meal period.
     */
    public function dinner(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Dinner',
            'sort_order' => 5,
        ]);
    }

    /**
     * Set a specific sort order.
     */
    public function withSortOrder(int $sortOrder): static
    {
        return $this->state(fn (array $attributes) => [
            'sort_order' => $sortOrder,
        ]);
    }

    /**
     * Set translations.
     *
     * @param array<string, string> $translations
     */
    public function withTranslations(array $translations): static
    {
        return $this->state(fn (array $attributes) => [
            'translations' => $translations,
        ]);
    }

    /**
     * Mark the meal period as deleted.
     */
    public function deleted(): static
    {
        return $this->state(fn (array $attributes) => [
            'deleted_at' => now(),
        ]);
    }
}
