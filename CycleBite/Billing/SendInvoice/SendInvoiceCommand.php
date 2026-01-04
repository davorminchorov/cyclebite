<?php

declare(strict_types=1);

namespace CycleBite\Billing\SendInvoice;

use App\Contracts\CommandInterface;

/**
 * Command to send an invoice to the customer.
 */
final readonly class SendInvoiceCommand implements CommandInterface
{
    public function __construct(
        public string $invoiceId,
        public string $sentBy,
        public ?string $recipientEmail = null,
    ) {}
}
