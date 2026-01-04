<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a customer is soft deleted.
 */
final class CustomerDeleted extends DomainEvent
{
    public function __construct(
        public readonly string $customerId,
        public readonly string $deletedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            customerId: $payload['customer_id'],
            deletedAt: $payload['deleted_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'customer_id' => $this->customerId,
            'deleted_at' => $this->deletedAt,
        ];
    }
}
