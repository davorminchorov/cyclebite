<?php

declare(strict_types=1);

namespace CycleBite\Billing\GenerateInvoice;

use App\Contracts\CommandInterface;

/**
 * Command to generate an invoice for an order.
 */
final readonly class GenerateInvoiceCommand implements CommandInterface
{
    /**
     * @param  array<array{id: string, recipe_id: string, description: string, quantity: int, unit_price_cents: int, line_total_cents: int}>  $lineItems
     */
    public function __construct(
        public string $tenantId,
        public string $orderId,
        public string $customerId,
        public array $lineItems,
        public int $subtotalCents,
        public int $totalCents,
        public string $currency = 'USD',
        public ?int $dueDays = 30,
    ) {}
}
