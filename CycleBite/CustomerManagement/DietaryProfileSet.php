<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a customer's dietary profile is set.
 */
final class DietaryProfileSet extends DomainEvent
{
    /**
     * @param  array<string>  $allergens
     * @param  array<string>  $dietaryPatterns
     */
    public function __construct(
        public readonly string $customerId,
        public readonly array $allergens,
        public readonly array $dietaryPatterns,
        public readonly ?string $specialInstructions,
        public readonly string $setAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            customerId: $payload['customer_id'],
            allergens: $payload['allergens'] ?? [],
            dietaryPatterns: $payload['dietary_patterns'] ?? [],
            specialInstructions: $payload['special_instructions'] ?? null,
            setAt: $payload['set_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'customer_id' => $this->customerId,
            'allergens' => $this->allergens,
            'dietary_patterns' => $this->dietaryPatterns,
            'special_instructions' => $this->specialInstructions,
            'set_at' => $this->setAt,
        ];
    }
}
