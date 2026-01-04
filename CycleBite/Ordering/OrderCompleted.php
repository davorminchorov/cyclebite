<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when an order is completed.
 */
final class OrderCompleted extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $completedBy,
        public readonly string $completedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            orderId: $payload['order_id'],
            completedBy: $payload['completed_by'],
            completedAt: $payload['completed_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'order_id' => $this->orderId,
            'completed_by' => $this->completedBy,
            'completed_at' => $this->completedAt,
        ];
    }
}
