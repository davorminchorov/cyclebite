<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a dietary conflict is detected between a customer's profile and menu items.
 */
final class DietaryConflictDetected extends DomainEvent
{
    /**
     * @param  array<array{recipe_id: string, recipe_name: string, allergens: array<string>}>  $conflicts
     */
    public function __construct(
        public readonly string $customerId,
        public readonly string $cycleMenuId,
        public readonly array $conflicts,
        public readonly string $detectedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            customerId: $payload['customer_id'],
            cycleMenuId: $payload['cycle_menu_id'],
            conflicts: $payload['conflicts'] ?? [],
            detectedAt: $payload['detected_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'customer_id' => $this->customerId,
            'cycle_menu_id' => $this->cycleMenuId,
            'conflicts' => $this->conflicts,
            'detected_at' => $this->detectedAt,
        ];
    }
}
