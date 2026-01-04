<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when an invoice is marked as overdue.
 */
final class InvoiceMarkedOverdue extends DomainEvent
{
    public function __construct(
        public readonly string $invoiceId,
        public readonly string $markedBy,
        public readonly string $markedAt,
        public readonly int $daysOverdue,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            invoiceId: $payload['invoice_id'],
            markedBy: $payload['marked_by'],
            markedAt: $payload['marked_at'],
            daysOverdue: $payload['days_overdue'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'invoice_id' => $this->invoiceId,
            'marked_by' => $this->markedBy,
            'marked_at' => $this->markedAt,
            'days_overdue' => $this->daysOverdue,
        ];
    }
}
