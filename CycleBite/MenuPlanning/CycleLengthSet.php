<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when the cycle length is set.
 */
final class CycleLengthSet extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly int $cycleLengthDays,
        public readonly string $setAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            cycleLengthDays: $payload['cycle_length_days'],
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
            'cycle_length_days' => $this->cycleLengthDays,
            'set_at' => $this->setAt,
        ];
    }
}
