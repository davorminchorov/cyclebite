<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\Identity\SnowflakeGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for creating Modifier instances in tests and seeders.
 *
 * @extends Factory<Modifier>
 */
class ModifierFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Modifier>
     */
    protected $model = Modifier::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => app(SnowflakeGenerator::class)->generate(),
            'modifier_group_id' => ModifierGroup::factory(),
            'name' => fake()->randomElement([
                'Small',
                'Medium',
                'Large',
                'Extra Large',
                'Chicken',
                'Beef',
                'Tofu',
                'No Onions',
                'Extra Cheese',
                'Mild',
                'Spicy',
            ]),
            'price_adjustment_cents' => fake()->randomElement([0, 0, 0, 100, 150, 200, 250, 300, -50]),
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }

    /**
     * Set the modifier group for this modifier.
     */
    public function forModifierGroup(ModifierGroup|string $modifierGroup): static
    {
        $modifierGroupId = $modifierGroup instanceof ModifierGroup ? $modifierGroup->id : $modifierGroup;

        return $this->state(fn (array $attributes) => [
            'modifier_group_id' => $modifierGroupId,
        ]);
    }

    /**
     * Set a specific price adjustment.
     */
    public function withPriceAdjustment(int $cents): static
    {
        return $this->state(fn (array $attributes) => [
            'price_adjustment_cents' => $cents,
        ]);
    }

    /**
     * Make this a free modifier.
     */
    public function free(): static
    {
        return $this->withPriceAdjustment(0);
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
