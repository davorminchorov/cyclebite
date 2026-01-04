<?php

declare(strict_types=1);

namespace CycleBite\Portal\PlacePortalOrder;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Identity\SnowflakeGenerator;
use App\Support\Result\Result;
use CycleBite\Catalog\Modifier;
use CycleBite\Catalog\Recipe;
use CycleBite\Ordering\Order;
use CycleBite\Ordering\OrderItem;
use CycleBite\Ordering\OrderStatus;

/**
 * Handler for PlacePortalOrderCommand.
 *
 * Validates items, calculates pricing, and creates the order directly.
 * For portal self-service, we create orders on the read model directly.
 */
final readonly class PlacePortalOrderHandler implements CommandHandlerInterface
{
    public function __construct(
        private SnowflakeGenerator $snowflakeGenerator,
    ) {}

    /**
     * @param PlacePortalOrderCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof PlacePortalOrderCommand);

        if (empty($command->items)) {
            return Result::failure('Order must contain at least one item.');
        }

        // Build order items with pricing
        $itemsData = [];
        $subtotalCents = 0;

        foreach ($command->items as $item) {
            // Fetch recipe for pricing - must belong to tenant
            $recipe = Recipe::query()
                ->withoutGlobalScopes()
                ->where('tenant_id', $command->tenantId)
                ->where('id', $item['recipe_id'])
                ->first();

            if ($recipe === null) {
                return Result::failure("Recipe {$item['recipe_id']} not found or not available.");
            }

            $unitPriceCents = $recipe->base_price_cents;
            $modifierAdjustmentsCents = 0;
            $resolvedModifiers = [];

            // Process modifiers if any
            if (! empty($item['modifiers'])) {
                foreach ($item['modifiers'] as $modifierSelection) {
                    $modifier = Modifier::find($modifierSelection['modifier_id']);

                    if ($modifier === null) {
                        return Result::failure("Modifier {$modifierSelection['modifier_id']} not found.");
                    }

                    $resolvedModifiers[] = [
                        'modifier_group_id' => $modifierSelection['modifier_group_id'],
                        'modifier_id' => $modifier->id,
                        'name' => $modifier->name,
                        'price_adjustment_cents' => $modifier->price_adjustment_cents,
                    ];

                    $modifierAdjustmentsCents += $modifier->price_adjustment_cents;
                }
            }

            $quantity = $item['quantity'];

            if ($quantity < 1) {
                return Result::failure('Item quantity must be at least 1.');
            }

            $lineTotalCents = ($unitPriceCents + $modifierAdjustmentsCents) * $quantity;

            $itemsData[] = [
                'id' => $this->snowflakeGenerator->generate(),
                'recipe_id' => $item['recipe_id'],
                'meal_period_id' => $item['meal_period_id'] ?? null,
                'quantity' => $quantity,
                'unit_price_cents' => $unitPriceCents,
                'modifiers' => ! empty($resolvedModifiers) ? $resolvedModifiers : null,
                'modifier_adjustments_cents' => $modifierAdjustmentsCents,
                'line_total_cents' => $lineTotalCents,
            ];

            $subtotalCents += $lineTotalCents;
        }

        $totalCents = $subtotalCents; // No additional fees in this system

        $orderId = $this->snowflakeGenerator->generate();

        // Create order directly
        $order = Order::create([
            'id' => $orderId,
            'tenant_id' => $command->tenantId,
            'customer_id' => $command->customerId,
            'cycle_menu_id' => $command->cycleMenuId,
            'order_date' => $command->orderDate,
            'status' => OrderStatus::Placed,
            'subtotal_cents' => $subtotalCents,
            'total_cents' => $totalCents,
            'notes' => $command->notes,
        ]);

        // Create order items
        foreach ($itemsData as $itemData) {
            OrderItem::create([
                'id' => $itemData['id'],
                'order_id' => $orderId,
                'recipe_id' => $itemData['recipe_id'],
                'meal_period_id' => $itemData['meal_period_id'],
                'quantity' => $itemData['quantity'],
                'unit_price_cents' => $itemData['unit_price_cents'],
                'modifiers' => $itemData['modifiers'],
                'modifier_adjustments_cents' => $itemData['modifier_adjustments_cents'],
                'line_total_cents' => $itemData['line_total_cents'],
            ]);
        }

        return Result::success([
            'order_id' => $orderId,
            'total_cents' => $totalCents,
        ]);
    }
}
