<?php

declare(strict_types=1);

namespace CycleBite\Tenant;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when an archived tenant is reactivated.
 */
final class TenantReactivated extends DomainEvent
{
    public function __construct(
        public readonly string $tenantId,
        public readonly string $reactivatedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            tenantId: $payload['tenant_id'],
            reactivatedAt: $payload['reactivated_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'tenant_id' => $this->tenantId,
            'reactivated_at' => $this->reactivatedAt,
        ];
    }
}
