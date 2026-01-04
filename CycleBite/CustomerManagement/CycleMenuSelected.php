<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a customer selects a cycle menu subscription.
 */
final class CycleMenuSelected extends DomainEvent
{
    public function __construct(
        public readonly string $customerId,
        public readonly string $cycleMenuId,
        public readonly ?string $previousCycleMenuId,
        public readonly string $selectedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            customerId: $payload['customer_id'],
            cycleMenuId: $payload['cycle_menu_id'],
            previousCycleMenuId: $payload['previous_cycle_menu_id'] ?? null,
            selectedAt: $payload['selected_at'],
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
            'previous_cycle_menu_id' => $this->previousCycleMenuId,
            'selected_at' => $this->selectedAt,
        ];
    }
}
