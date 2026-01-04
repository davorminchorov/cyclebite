<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a menu day is added.
 */
final class MenuDayAdded extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly string $menuDayId,
        public readonly int $dayNumber,
        public readonly string $addedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            menuDayId: $payload['menu_day_id'],
            dayNumber: $payload['day_number'],
            addedAt: $payload['added_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'cycle_menu_id' => $this->cycleMenuId,
            'menu_day_id' => $this->menuDayId,
            'day_number' => $this->dayNumber,
            'added_at' => $this->addedAt,
        ];
    }
}
