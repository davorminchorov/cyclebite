<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a menu is submitted for review.
 */
final class MenuSubmittedForReview extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly string $submittedBy,
        public readonly string $submittedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            submittedBy: $payload['submitted_by'],
            submittedAt: $payload['submitted_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'cycle_menu_id' => $this->cycleMenuId,
            'submitted_by' => $this->submittedBy,
            'submitted_at' => $this->submittedAt,
        ];
    }
}
