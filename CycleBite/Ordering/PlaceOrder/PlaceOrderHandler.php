<?php

declare(strict_types=1);

namespace CycleBite\Ordering\PlaceOrder;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Catalog\Recipe;
use CycleBite\Catalog\Modifier;
use CycleBite\Ordering\OrderAggregate;
use CycleBite\Ordering\OrderId;
use CycleBite\Ordering\OrderItemId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for PlaceOrderCommand.
 */
final readonly class PlaceOrderHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param  PlaceOrderCommand  $command
     */
    public function handle(CommandInterface $command): Result
    {
        // Build order items with pricing
        $items = [];
        $subtotalCents = 0;

        foreach ($command->items as $item) {
            // Fetch recipe for pricing
            $recipe = Recipe::withoutGlobalScopes()->find($item['recipe_id']);

            if ($recipe === null) {
                return Result::failure("Recipe {$item['recipe_id']} not found.");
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
            $lineTotalCents = ($unitPriceCents + $modifierAdjustmentsCents) * $quantity;

            $items[] = [
                'id' => OrderItemId::create()->toString(),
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

        $orderId = OrderId::create();

        $order = OrderAggregate::place(
            orderId: $orderId,
            tenantId: $command->tenantId,
            customerId: $command->customerId,
            cycleMenuId: $command->cycleMenuId,
            orderDate: $command->orderDate,
            items: $items,
            subtotalCents: $subtotalCents,
            totalCents: $totalCents,
            notes: $command->notes,
        );

        $this->repository->persist($order);

        return Result::success($orderId->toString());
    }
}
