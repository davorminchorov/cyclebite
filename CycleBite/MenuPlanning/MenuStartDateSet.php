<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a menu start date is set.
 */
final class MenuStartDateSet extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly string $startsOn,
        public readonly string $setAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            startsOn: $payload['starts_on'],
            setAt: $payload['set_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'cycle_menu_id' => $this->cycleMenuId,
            'starts_on' => $this->startsOn,
            'set_at' => $this->setAt,
        ];
    }
}
