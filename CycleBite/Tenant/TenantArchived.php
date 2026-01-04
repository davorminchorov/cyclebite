<?php

declare(strict_types=1);

namespace CycleBite\Tenant;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a tenant is archived (soft deleted).
 */
final class TenantArchived extends DomainEvent
{
    public function __construct(
        public readonly string $tenantId,
        public readonly ?string $reason,
        public readonly string $archivedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            tenantId: $payload['tenant_id'],
            reason: $payload['reason'] ?? null,
            archivedAt: $payload['archived_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'tenant_id' => $this->tenantId,
            'reason' => $this->reason,
            'archived_at' => $this->archivedAt,
        ];
    }
}
