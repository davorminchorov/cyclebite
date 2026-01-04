<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\Identity\SnowflakeGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for OrderItem model.
 *
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $generator = app(SnowflakeGenerator::class);

        $unitPriceCents = fake()->numberBetween(800, 2500);
        $quantity = fake()->numberBetween(1, 3);
        $modifierAdjustmentsCents = 0;
        $lineTotalCents = ($unitPriceCents + $modifierAdjustmentsCents) * $quantity;

        return [
            'id' => $generator->generate(),
            'order_id' => $generator->generate(),
            'recipe_id' => $generator->generate(),
            'meal_period_id' => null,
            'quantity' => $quantity,
            'unit_price_cents' => $unitPriceCents,
            'modifiers' => null,
            'modifier_adjustments_cents' => $modifierAdjustmentsCents,
            'line_total_cents' => $lineTotalCents,
        ];
    }

    /**
     * Set the item's order.
     */
    public function forOrder(string $orderId): static
    {
        return $this->state(fn () => [
            'order_id' => $orderId,
        ]);
    }

    /**
     * Set the item's recipe.
     */
    public function forRecipe(string $recipeId): static
    {
        return $this->state(fn () => [
            'recipe_id' => $recipeId,
        ]);
    }

    /**
     * Set the item's meal period.
     */
    public function forMealPeriod(int $mealPeriodId): static
    {
        return $this->state(fn () => [
            'meal_period_id' => $mealPeriodId,
        ]);
    }

    /**
     * Set the quantity.
     */
    public function withQuantity(int $quantity): static
    {
        return $this->state(function (array $attributes) use ($quantity) {
            $unitPrice = $attributes['unit_price_cents'] ?? 1000;
            $modifierAdjustments = $attributes['modifier_adjustments_cents'] ?? 0;

            return [
                'quantity' => $quantity,
                'line_total_cents' => ($unitPrice + $modifierAdjustments) * $quantity,
            ];
        });
    }

    /**
     * Set the unit price in cents.
     */
    public function withUnitPrice(int $priceCents): static
    {
        return $this->state(function (array $attributes) use ($priceCents) {
            $quantity = $attributes['quantity'] ?? 1;
            $modifierAdjustments = $attributes['modifier_adjustments_cents'] ?? 0;

            return [
                'unit_price_cents' => $priceCents,
                'line_total_cents' => ($priceCents + $modifierAdjustments) * $quantity,
            ];
        });
    }

    /**
     * Add modifiers to the item.
     *
     * @param  array<array{modifier_group_id: string, modifier_id: string, name: string, price_adjustment_cents: int}>  $modifiers
     */
    public function withModifiers(array $modifiers): static
    {
        return $this->state(function (array $attributes) use ($modifiers) {
            $modifierAdjustments = array_sum(array_column($modifiers, 'price_adjustment_cents'));
            $quantity = $attributes['quantity'] ?? 1;
            $unitPrice = $attributes['unit_price_cents'] ?? 1000;

            return [
                'modifiers' => $modifiers,
                'modifier_adjustments_cents' => $modifierAdjustments,
                'line_total_cents' => ($unitPrice + $modifierAdjustments) * $quantity,
            ];
        });
    }

    /**
     * Create an item with a simple modifier.
     */
    public function withSimpleModifier(string $name, int $adjustmentCents): static
    {
        $generator = app(SnowflakeGenerator::class);

        return $this->withModifiers([
            [
                'modifier_group_id' => $generator->generate(),
                'modifier_id' => $generator->generate(),
                'name' => $name,
                'price_adjustment_cents' => $adjustmentCents,
            ],
        ]);
    }

    /**
     * Set exact pricing.
     */
    public function withPricing(int $unitPriceCents, int $quantity = 1, int $modifierAdjustmentsCents = 0): static
    {
        $lineTotalCents = ($unitPriceCents + $modifierAdjustmentsCents) * $quantity;

        return $this->state(fn () => [
            'unit_price_cents' => $unitPriceCents,
            'quantity' => $quantity,
            'modifier_adjustments_cents' => $modifierAdjustmentsCents,
            'line_total_cents' => $lineTotalCents,
        ]);
    }
}
