<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a menu is resumed.
 */
final class MenuResumed extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly int $resumeAtDayNumber,
        public readonly string $resumedBy,
        public readonly string $resumedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            resumeAtDayNumber: $payload['resume_at_day_number'],
            resumedBy: $payload['resumed_by'],
            resumedAt: $payload['resumed_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'cycle_menu_id' => $this->cycleMenuId,
            'resume_at_day_number' => $this->resumeAtDayNumber,
            'resumed_by' => $this->resumedBy,
            'resumed_at' => $this->resumedAt,
        ];
    }
}
