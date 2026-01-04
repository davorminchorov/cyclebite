<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when an invoice is sent to the customer.
 */
final class InvoiceSent extends DomainEvent
{
    public function __construct(
        public readonly string $invoiceId,
        public readonly string $sentBy,
        public readonly string $sentAt,
        public readonly ?string $recipientEmail = null,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            invoiceId: $payload['invoice_id'],
            sentBy: $payload['sent_by'],
            sentAt: $payload['sent_at'],
            recipientEmail: $payload['recipient_email'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'invoice_id' => $this->invoiceId,
            'sent_by' => $this->sentBy,
            'sent_at' => $this->sentAt,
            'recipient_email' => $this->recipientEmail,
        ];
    }
}
