<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a cycle menu is updated.
 */
final class CycleMenuUpdated extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly ?string $name,
        public readonly ?string $description,
        public readonly string $updatedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            name: $payload['name'] ?? null,
            description: $payload['description'] ?? null,
            updatedAt: $payload['updated_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'cycle_menu_id' => $this->cycleMenuId,
            'name' => $this->name,
            'description' => $this->description,
            'updated_at' => $this->updatedAt,
        ];
    }
}
