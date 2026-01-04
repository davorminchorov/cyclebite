<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when pause behavior is configured.
 */
final class PauseBehaviorConfigured extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly string $pauseBehavior,
        public readonly string $configuredAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            pauseBehavior: $payload['pause_behavior'],
            configuredAt: $payload['configured_at'],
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
            'configured_at' => $this->configuredAt,
        ];
    }
}
