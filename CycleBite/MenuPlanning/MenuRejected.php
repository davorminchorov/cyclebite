<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a menu is rejected.
 */
final class MenuRejected extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly string $rejectedBy,
        public readonly ?string $reason,
        public readonly string $rejectedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            rejectedBy: $payload['rejected_by'],
            reason: $payload['reason'] ?? null,
            rejectedAt: $payload['rejected_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'cycle_menu_id' => $this->cycleMenuId,
            'rejected_by' => $this->rejectedBy,
            'reason' => $this->reason,
            'rejected_at' => $this->rejectedAt,
        ];
    }
}
