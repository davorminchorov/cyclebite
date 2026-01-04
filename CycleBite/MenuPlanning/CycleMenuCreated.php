<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a new cycle menu is created.
 */
final class CycleMenuCreated extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly string $tenantId,
        public readonly string $name,
        public readonly ?string $description,
        public readonly int $cycleLengthDays,
        public readonly string $pauseBehavior,
        public readonly string $createdBy,
        public readonly string $createdAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            tenantId: $payload['tenant_id'],
            name: $payload['name'],
            description: $payload['description'] ?? null,
            cycleLengthDays: $payload['cycle_length_days'],
            pauseBehavior: $payload['pause_behavior'],
            createdBy: $payload['created_by'],
            createdAt: $payload['created_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'cycle_menu_id' => $this->cycleMenuId,
            'tenant_id' => $this->tenantId,
            'name' => $this->name,
            'description' => $this->description,
            'cycle_length_days' => $this->cycleLengthDays,
            'pause_behavior' => $this->pauseBehavior,
            'created_by' => $this->createdBy,
            'created_at' => $this->createdAt,
        ];
    }
}
