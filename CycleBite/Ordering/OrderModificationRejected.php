<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when an order modification is rejected by staff.
 */
final class OrderModificationRejected extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $rejectedBy,
        public readonly ?string $reason,
        public readonly string $rejectedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            orderId: $payload['order_id'],
            rejectedBy: $payload['rejected_by'],
            reason: $payload['reason'] ?? null,
            rejectedAt: $payload['rejected_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'order_id' => $this->orderId,
            'rejected_by' => $this->rejectedBy,
            'reason' => $this->reason,
            'rejected_at' => $this->rejectedAt,
        ];
    }
}
