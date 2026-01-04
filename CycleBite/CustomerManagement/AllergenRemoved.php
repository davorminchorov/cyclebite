<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when an allergen is removed from a customer's dietary profile.
 */
final class AllergenRemoved extends DomainEvent
{
    public function __construct(
        public readonly string $customerId,
        public readonly string $allergen,
        public readonly string $removedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            customerId: $payload['customer_id'],
            allergen: $payload['allergen'],
            removedAt: $payload['removed_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'customer_id' => $this->customerId,
            'allergen' => $this->allergen,
            'removed_at' => $this->removedAt,
        ];
    }
}
