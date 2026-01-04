<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when order preparation has started.
 */
final class PreparationStarted extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $startedBy,
        public readonly string $startedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            orderId: $payload['order_id'],
            startedBy: $payload['started_by'],
            startedAt: $payload['started_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'order_id' => $this->orderId,
            'started_by' => $this->startedBy,
            'started_at' => $this->startedAt,
        ];
    }
}
