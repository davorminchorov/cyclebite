<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a menu is published.
 */
final class MenuPublished extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly string $tenantId,
        public readonly string $publishedBy,
        public readonly string $publishedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            tenantId: $payload['tenant_id'],
            publishedBy: $payload['published_by'],
            publishedAt: $payload['published_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'cycle_menu_id' => $this->cycleMenuId,
            'tenant_id' => $this->tenantId,
            'published_by' => $this->publishedBy,
            'published_at' => $this->publishedAt,
        ];
    }
}
