<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when changes are requested on a menu.
 */
final class ChangesRequested extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly string $requestedBy,
        public readonly string $feedback,
        public readonly string $requestedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            requestedBy: $payload['requested_by'],
            feedback: $payload['feedback'],
            requestedAt: $payload['requested_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'cycle_menu_id' => $this->cycleMenuId,
            'requested_by' => $this->requestedBy,
            'feedback' => $this->feedback,
            'requested_at' => $this->requestedAt,
        ];
    }
}
