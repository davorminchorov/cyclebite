<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a customer requests an order modification.
 */
final class OrderModificationRequested extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $requestedBy,
        public readonly string $changeRequest,
        public readonly string $requestedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            orderId: $payload['order_id'],
            requestedBy: $payload['requested_by'],
            changeRequest: $payload['change_request'],
            requestedAt: $payload['requested_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'order_id' => $this->orderId,
            'requested_by' => $this->requestedBy,
            'change_request' => $this->changeRequest,
            'requested_at' => $this->requestedAt,
        ];
    }
}
