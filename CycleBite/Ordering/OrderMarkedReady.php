<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when an order is marked ready for pickup/delivery.
 */
final class OrderMarkedReady extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $readyBy,
        public readonly string $readyAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            orderId: $payload['order_id'],
            readyBy: $payload['ready_by'],
            readyAt: $payload['ready_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'order_id' => $this->orderId,
            'ready_by' => $this->readyBy,
            'ready_at' => $this->readyAt,
        ];
    }
}
