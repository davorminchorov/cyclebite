<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when an invoice is amended (line items adjusted).
 */
final class InvoiceAmended extends DomainEvent
{
    /**
     * @param  array<array{id: string, recipe_id: string, description: string, quantity: int, unit_price_cents: int, line_total_cents: int}>  $lineItems
     */
    public function __construct(
        public readonly string $invoiceId,
        public readonly array $lineItems,
        public readonly int $previousSubtotalCents,
        public readonly int $newSubtotalCents,
        public readonly int $previousTotalCents,
        public readonly int $newTotalCents,
        public readonly string $amendedBy,
        public readonly string $amendedAt,
        public readonly ?string $reason = null,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            invoiceId: $payload['invoice_id'],
            lineItems: $payload['line_items'] ?? [],
            previousSubtotalCents: $payload['previous_subtotal_cents'],
            newSubtotalCents: $payload['new_subtotal_cents'],
            previousTotalCents: $payload['previous_total_cents'],
            newTotalCents: $payload['new_total_cents'],
            amendedBy: $payload['amended_by'],
            amendedAt: $payload['amended_at'],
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
            'line_items' => $this->lineItems,
            'previous_subtotal_cents' => $this->previousSubtotalCents,
            'new_subtotal_cents' => $this->newSubtotalCents,
            'previous_total_cents' => $this->previousTotalCents,
            'new_total_cents' => $this->newTotalCents,
            'amended_by' => $this->amendedBy,
            'amended_at' => $this->amendedAt,
            'reason' => $this->reason,
        ];
    }
}
