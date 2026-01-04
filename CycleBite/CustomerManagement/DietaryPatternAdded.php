<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a dietary pattern is added to a customer's profile.
 */
final class DietaryPatternAdded extends DomainEvent
{
    public function __construct(
        public readonly string $customerId,
        public readonly string $dietaryPattern,
        public readonly string $addedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            customerId: $payload['customer_id'],
            dietaryPattern: $payload['dietary_pattern'],
            addedAt: $payload['added_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'customer_id' => $this->customerId,
            'dietary_pattern' => $this->dietaryPattern,
            'added_at' => $this->addedAt,
        ];
    }
}
