<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a new order is placed.
 */
final class OrderPlaced extends DomainEvent
{
    /**
     * @param  array<array{id: string, recipe_id: string, meal_period_id: string|null, quantity: int, unit_price_cents: int, modifiers: array<array{modifier_group_id: string, modifier_id: string, name: string, price_adjustment_cents: int}>|null, modifier_adjustments_cents: int, line_total_cents: int}>  $items
     */
    public function __construct(
        public readonly string $orderId,
        public readonly string $tenantId,
        public readonly string $customerId,
        public readonly ?string $cycleMenuId,
        public readonly string $orderDate,
        public readonly array $items,
        public readonly int $subtotalCents,
        public readonly int $totalCents,
        public readonly ?string $notes,
        public readonly string $placedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            orderId: $payload['order_id'],
            tenantId: $payload['tenant_id'],
            customerId: $payload['customer_id'],
            cycleMenuId: $payload['cycle_menu_id'] ?? null,
            orderDate: $payload['order_date'],
            items: $payload['items'] ?? [],
            subtotalCents: $payload['subtotal_cents'],
            totalCents: $payload['total_cents'],
            notes: $payload['notes'] ?? null,
            placedAt: $payload['placed_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'order_id' => $this->orderId,
            'tenant_id' => $this->tenantId,
            'customer_id' => $this->customerId,
            'cycle_menu_id' => $this->cycleMenuId,
            'order_date' => $this->orderDate,
            'items' => $this->items,
            'subtotal_cents' => $this->subtotalCents,
            'total_cents' => $this->totalCents,
            'notes' => $this->notes,
            'placed_at' => $this->placedAt,
        ];
    }
}
