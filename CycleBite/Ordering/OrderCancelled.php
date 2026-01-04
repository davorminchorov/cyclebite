<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when an order is cancelled.
 */
final class OrderCancelled extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $cancelledBy,
        public readonly ?string $reason,
        public readonly string $cancelledAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            orderId: $payload['order_id'],
            cancelledBy: $payload['cancelled_by'],
            reason: $payload['reason'] ?? null,
            cancelledAt: $payload['cancelled_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'order_id' => $this->orderId,
            'cancelled_by' => $this->cancelledBy,
            'reason' => $this->reason,
            'cancelled_at' => $this->cancelledAt,
        ];
    }
}
