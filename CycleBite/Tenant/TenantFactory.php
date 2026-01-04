<?php

declare(strict_types=1);

namespace CycleBite\Tenant;

use App\Support\Identity\SnowflakeGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for creating Tenant instances in tests and seeders.
 *
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Tenant>
     */
    protected $model = Tenant::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => app(SnowflakeGenerator::class)->generate(),
            'name' => fake()->company(),
            'timezone' => fake()->timezone(),
            'locale' => fake()->randomElement(['en', 'es', 'fr', 'de']),
            'settings' => [],
            'billing_status' => BillingStatus::Active->value,
        ];
    }

    /**
     * Indicate that the tenant is on trial.
     */
    public function trial(): static
    {
        return $this->state(fn (array $attributes) => [
            'billing_status' => BillingStatus::Trial->value,
        ]);
    }

    /**
     * Indicate that the tenant has past due billing.
     */
    public function pastDue(): static
    {
        return $this->state(fn (array $attributes) => [
            'billing_status' => BillingStatus::PastDue->value,
        ]);
    }

    /**
     * Indicate that the tenant is suspended.
     */
    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'billing_status' => BillingStatus::Suspended->value,
        ]);
    }

    /**
     * Indicate that the tenant is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'billing_status' => BillingStatus::Cancelled->value,
        ]);
    }

    /**
     * Indicate that the tenant is archived.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'deleted_at' => now(),
        ]);
    }

    /**
     * Set the tenant's timezone.
     */
    public function withTimezone(string $timezone): static
    {
        return $this->state(fn (array $attributes) => [
            'timezone' => $timezone,
        ]);
    }

    /**
     * Set the tenant's locale.
     */
    public function withLocale(string $locale): static
    {
        return $this->state(fn (array $attributes) => [
            'locale' => $locale,
        ]);
    }

    /**
     * Set custom settings for the tenant.
     *
     * @param array<string, mixed> $settings
     */
    public function withSettings(array $settings): static
    {
        return $this->state(fn (array $attributes) => [
            'settings' => array_merge($attributes['settings'] ?? [], $settings),
        ]);
    }

    /**
     * Set meal periods for the tenant.
     *
     * @param array<int, array{name: string, sort_order: int}> $mealPeriods
     */
    public function withMealPeriods(array $mealPeriods): static
    {
        return $this->state(fn (array $attributes) => [
            'settings' => array_merge($attributes['settings'] ?? [], [
                'meal_periods' => $mealPeriods,
            ]),
        ]);
    }

    /**
     * Set default meal periods (Breakfast, Lunch, Dinner).
     */
    public function withDefaultMealPeriods(): static
    {
        return $this->withMealPeriods([
            ['name' => 'Breakfast', 'sort_order' => 0],
            ['name' => 'Lunch', 'sort_order' => 1],
            ['name' => 'Dinner', 'sort_order' => 2],
        ]);
    }
}
