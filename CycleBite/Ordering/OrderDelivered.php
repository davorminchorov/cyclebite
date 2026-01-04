<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when an order is marked as delivered.
 */
final class OrderDelivered extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $deliveredBy,
        public readonly string $deliveredAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            orderId: $payload['order_id'],
            deliveredBy: $payload['delivered_by'],
            deliveredAt: $payload['delivered_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'order_id' => $this->orderId,
            'delivered_by' => $this->deliveredBy,
            'delivered_at' => $this->deliveredAt,
        ];
    }
}
