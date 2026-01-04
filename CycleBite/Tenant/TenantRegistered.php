<?php

declare(strict_types=1);

namespace CycleBite\Tenant;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a new tenant is registered.
 */
final class TenantRegistered extends DomainEvent
{
    public function __construct(
        public readonly string $tenantId,
        public readonly string $name,
        public readonly string $timezone,
        public readonly string $locale,
        public readonly string $registeredAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            tenantId: $payload['tenant_id'],
            name: $payload['name'],
            timezone: $payload['timezone'],
            locale: $payload['locale'],
            registeredAt: $payload['registered_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'tenant_id' => $this->tenantId,
            'name' => $this->name,
            'timezone' => $this->timezone,
            'locale' => $this->locale,
            'registered_at' => $this->registeredAt,
        ];
    }
}
