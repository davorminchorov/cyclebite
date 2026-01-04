<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when an invoice is cancelled.
 */
final class InvoiceCancelled extends DomainEvent
{
    public function __construct(
        public readonly string $invoiceId,
        public readonly string $cancelledBy,
        public readonly string $cancelledAt,
        public readonly ?string $reason = null,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            invoiceId: $payload['invoice_id'],
            cancelledBy: $payload['cancelled_by'],
            cancelledAt: $payload['cancelled_at'],
            reason: $payload['reason'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'invoice_id' => $this->invoiceId,
            'cancelled_by' => $this->cancelledBy,
            'cancelled_at' => $this->cancelledAt,
            'reason' => $this->reason,
        ];
    }
}
