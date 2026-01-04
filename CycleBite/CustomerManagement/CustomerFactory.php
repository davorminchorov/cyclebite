<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use App\Support\Identity\SnowflakeGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for Customer model.
 *
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $generator = app(SnowflakeGenerator::class);

        return [
            'id' => $generator->generate(),
            'tenant_id' => $generator->generate(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'notes' => fake()->optional()->sentence(),
            'tags' => [],
            'allergens' => [],
            'dietary_patterns' => [],
            'special_instructions' => null,
            'cycle_menu_id' => null,
        ];
    }

    /**
     * Set the customer's tenant.
     */
    public function forTenant(string $tenantId): static
    {
        return $this->state(fn () => [
            'tenant_id' => $tenantId,
        ]);
    }

    /**
     * Add tags to the customer.
     *
     * @param  array<string>  $tags
     */
    public function withTags(array $tags): static
    {
        return $this->state(fn () => [
            'tags' => array_map('strtolower', $tags),
        ]);
    }

    /**
     * Add allergens to the customer.
     *
     * @param  array<string>  $allergens
     */
    public function withAllergens(array $allergens): static
    {
        return $this->state(fn () => [
            'allergens' => array_map('strtolower', $allergens),
        ]);
    }

    /**
     * Add dietary patterns to the customer.
     *
     * @param  array<string>  $patterns
     */
    public function withDietaryPatterns(array $patterns): static
    {
        return $this->state(fn () => [
            'dietary_patterns' => array_map('strtolower', $patterns),
        ]);
    }

    /**
     * Set special instructions for the customer.
     */
    public function withSpecialInstructions(string $instructions): static
    {
        return $this->state(fn () => [
            'special_instructions' => $instructions,
        ]);
    }

    /**
     * Subscribe the customer to a cycle menu.
     */
    public function subscribedToMenu(string $cycleMenuId): static
    {
        return $this->state(fn () => [
            'cycle_menu_id' => $cycleMenuId,
        ]);
    }

    /**
     * Create a customer with common allergens (for testing).
     */
    public function withCommonAllergens(): static
    {
        return $this->withAllergens(['gluten', 'dairy', 'nuts']);
    }

    /**
     * Create a customer following a vegetarian diet.
     */
    public function vegetarian(): static
    {
        return $this->withDietaryPatterns(['vegetarian']);
    }

    /**
     * Create a customer following a vegan diet.
     */
    public function vegan(): static
    {
        return $this->withDietaryPatterns(['vegan']);
    }

    /**
     * Create a VIP customer.
     */
    public function vip(): static
    {
        return $this->withTags(['vip']);
    }
}
