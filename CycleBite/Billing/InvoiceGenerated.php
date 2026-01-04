<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a new invoice is generated.
 */
final class InvoiceGenerated extends DomainEvent
{
    /**
     * @param  array<array{id: string, recipe_id: string, description: string, quantity: int, unit_price_cents: int, line_total_cents: int}>  $lineItems
     */
    public function __construct(
        public readonly string $invoiceId,
        public readonly string $tenantId,
        public readonly string $orderId,
        public readonly string $customerId,
        public readonly string $invoiceNumber,
        public readonly array $lineItems,
        public readonly int $subtotalCents,
        public readonly int $totalCents,
        public readonly string $currency,
        public readonly string $dueDate,
        public readonly string $generatedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            invoiceId: $payload['invoice_id'],
            tenantId: $payload['tenant_id'],
            orderId: $payload['order_id'],
            customerId: $payload['customer_id'],
            invoiceNumber: $payload['invoice_number'],
            lineItems: $payload['line_items'] ?? [],
            subtotalCents: $payload['subtotal_cents'],
            totalCents: $payload['total_cents'],
            currency: $payload['currency'],
            dueDate: $payload['due_date'],
            generatedAt: $payload['generated_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'invoice_id' => $this->invoiceId,
            'tenant_id' => $this->tenantId,
            'order_id' => $this->orderId,
            'customer_id' => $this->customerId,
            'invoice_number' => $this->invoiceNumber,
            'line_items' => $this->lineItems,
            'subtotal_cents' => $this->subtotalCents,
            'total_cents' => $this->totalCents,
            'currency' => $this->currency,
            'due_date' => $this->dueDate,
            'generated_at' => $this->generatedAt,
        ];
    }
}
