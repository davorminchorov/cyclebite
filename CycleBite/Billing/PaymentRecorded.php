<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a payment is recorded against an invoice.
 */
final class PaymentRecorded extends DomainEvent
{
    public function __construct(
        public readonly string $invoiceId,
        public readonly string $paymentId,
        public readonly int $amountCents,
        public readonly string $currency,
        public readonly string $paymentMethod,
        public readonly ?string $referenceNumber,
        public readonly string $recordedBy,
        public readonly string $recordedAt,
        public readonly ?string $notes = null,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            invoiceId: $payload['invoice_id'],
            paymentId: $payload['payment_id'],
            amountCents: $payload['amount_cents'],
            currency: $payload['currency'],
            paymentMethod: $payload['payment_method'],
            referenceNumber: $payload['reference_number'] ?? null,
            recordedBy: $payload['recorded_by'],
            recordedAt: $payload['recorded_at'],
            notes: $payload['notes'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'invoice_id' => $this->invoiceId,
            'payment_id' => $this->paymentId,
            'amount_cents' => $this->amountCents,
            'currency' => $this->currency,
            'payment_method' => $this->paymentMethod,
            'reference_number' => $this->referenceNumber,
            'recorded_by' => $this->recordedBy,
            'recorded_at' => $this->recordedAt,
            'notes' => $this->notes,
        ];
    }
}
