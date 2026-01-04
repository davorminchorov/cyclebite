<?php

declare(strict_types=1);

namespace CycleBite\Tenant;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when tenant settings are configured.
 */
final class TenantSettingsConfigured extends DomainEvent
{
    /**
     * @param array<string, mixed> $settings
     */
    public function __construct(
        public readonly string $tenantId,
        public readonly ?string $timezone,
        public readonly ?string $locale,
        public readonly array $settings,
        public readonly string $configuredAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            tenantId: $payload['tenant_id'],
            timezone: $payload['timezone'] ?? null,
            locale: $payload['locale'] ?? null,
            settings: $payload['settings'] ?? [],
            configuredAt: $payload['configured_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'tenant_id' => $this->tenantId,
            'timezone' => $this->timezone,
            'locale' => $this->locale,
            'settings' => $this->settings,
            'configured_at' => $this->configuredAt,
        ];
    }
}
