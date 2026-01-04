<?php

declare(strict_types=1);

namespace CycleBite\Billing\RecordPayment;

use App\Contracts\CommandInterface;

/**
 * Command to record a payment against an invoice.
 */
final readonly class RecordPaymentCommand implements CommandInterface
{
    public function __construct(
        public string $invoiceId,
        public int $amountCents,
        public string $paymentMethod,
        public string $recordedBy,
        public ?string $referenceNumber = null,
        public ?string $notes = null,
    ) {}
}
