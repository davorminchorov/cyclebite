<?php

declare(strict_types=1);

namespace CycleBite\Billing\AmendInvoice;

use App\Contracts\CommandInterface;

/**
 * Command to amend an invoice (adjust line items).
 */
final readonly class AmendInvoiceCommand implements CommandInterface
{
    /**
     * @param  array<array{id: string, recipe_id: string, description: string, quantity: int, unit_price_cents: int, line_total_cents: int}>  $lineItems
     */
    public function __construct(
        public string $invoiceId,
        public array $lineItems,
        public int $subtotalCents,
        public int $totalCents,
        public string $amendedBy,
        public ?string $reason = null,
    ) {}
}
