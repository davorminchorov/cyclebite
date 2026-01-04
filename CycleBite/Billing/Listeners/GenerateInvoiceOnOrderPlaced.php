<?php

declare(strict_types=1);

namespace CycleBite\Billing\Listeners;

use App\Support\Bus\CommandBus;
use CycleBite\Billing\GenerateInvoice\GenerateInvoiceCommand;
use CycleBite\Ordering\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Listener that generates an invoice when an order is placed.
 *
 * This creates a 1:1 relationship between orders and invoices.
 */
class GenerateInvoiceOnOrderPlaced implements ShouldQueue
{
    /**
     * The queue connection that should be used.
     */
    public string $connection = 'redis';

    /**
     * The name of the queue the job should be sent to.
     */
    public string $queue = 'default';

    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    /**
     * Handle the event.
     */
    public function handle(OrderPlaced $event): void
    {
        // Transform order items to invoice line items
        $lineItems = array_map(function (array $item) {
            return [
                'id' => $item['id'],
                'recipe_id' => $item['recipe_id'],
                'description' => $this->getRecipeDescription($item['recipe_id']),
                'quantity' => $item['quantity'],
                'unit_price_cents' => $item['unit_price_cents'] + $item['modifier_adjustments_cents'],
                'line_total_cents' => $item['line_total_cents'],
            ];
        }, $event->items);

        $command = new GenerateInvoiceCommand(
            tenantId: $event->tenantId,
            orderId: $event->orderId,
            customerId: $event->customerId,
            lineItems: $lineItems,
            subtotalCents: $event->subtotalCents,
            totalCents: $event->totalCents,
            currency: 'USD',
            dueDays: 30,
        );

        $this->commandBus->dispatch($command);
    }

    /**
     * Get a description for the recipe.
     */
    private function getRecipeDescription(string $recipeId): string
    {
        $recipe = \CycleBite\Catalog\Recipe::withoutGlobalScopes()->find($recipeId);

        return $recipe?->name ?? 'Unknown Item';
    }
}
