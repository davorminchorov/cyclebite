<?php

declare(strict_types=1);

namespace CycleBite\Billing\CancelInvoice;

use App\Contracts\CommandInterface;

/**
 * Command to cancel an invoice.
 */
final readonly class CancelInvoiceCommand implements CommandInterface
{
    public function __construct(
        public string $invoiceId,
        public string $cancelledBy,
        public ?string $reason = null,
    ) {}
}
