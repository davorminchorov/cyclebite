<?php

declare(strict_types=1);

namespace CycleBite\Tenant;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when meal periods are configured for a tenant.
 */
final class MealPeriodsConfigured extends DomainEvent
{
    /**
     * @param array<int, array{name: string, sort_order: int}> $mealPeriods
     */
    public function __construct(
        public readonly string $tenantId,
        public readonly array $mealPeriods,
        public readonly string $configuredAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            tenantId: $payload['tenant_id'],
            mealPeriods: $payload['meal_periods'],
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
            'meal_periods' => $this->mealPeriods,
            'configured_at' => $this->configuredAt,
        ];
    }
}
