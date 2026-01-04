<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when an order modification is approved by staff.
 */
final class OrderModificationApproved extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $approvedBy,
        public readonly string $approvedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            orderId: $payload['order_id'],
            approvedBy: $payload['approved_by'],
            approvedAt: $payload['approved_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'order_id' => $this->orderId,
            'approved_by' => $this->approvedBy,
            'approved_at' => $this->approvedAt,
        ];
    }
}
