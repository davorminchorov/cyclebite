<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a menu is archived.
 */
final class MenuArchived extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly string $archivedBy,
        public readonly string $archivedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            archivedBy: $payload['archived_by'],
            archivedAt: $payload['archived_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'cycle_menu_id' => $this->cycleMenuId,
            'archived_by' => $this->archivedBy,
            'archived_at' => $this->archivedAt,
        ];
    }
}
