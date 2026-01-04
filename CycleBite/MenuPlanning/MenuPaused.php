<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a menu is paused.
 */
final class MenuPaused extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly string $pauseBehavior,
        public readonly int $pausedAtDayNumber,
        public readonly string $pausedBy,
        public readonly string $pausedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            pauseBehavior: $payload['pause_behavior'],
            pausedAtDayNumber: $payload['paused_at_day_number'],
            pausedBy: $payload['paused_by'],
            pausedAt: $payload['paused_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'cycle_menu_id' => $this->cycleMenuId,
            'pause_behavior' => $this->pauseBehavior,
            'paused_at_day_number' => $this->pausedAtDayNumber,
            'paused_by' => $this->pausedBy,
            'paused_at' => $this->pausedAt,
        ];
    }
}
