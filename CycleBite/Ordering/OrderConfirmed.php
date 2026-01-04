<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when an order is confirmed by staff.
 */
final class OrderConfirmed extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $confirmedBy,
        public readonly string $confirmedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            orderId: $payload['order_id'],
            confirmedBy: $payload['confirmed_by'],
            confirmedAt: $payload['confirmed_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'order_id' => $this->orderId,
            'confirmed_by' => $this->confirmedBy,
            'confirmed_at' => $this->confirmedAt,
        ];
    }
}
