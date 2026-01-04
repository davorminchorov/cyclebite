<?php

declare(strict_types=1);

namespace App\Support\EventSourcing;

/**
 * Base aggregate root for tenant-scoped aggregates.
 *
 * Ensures the tenant ID is tracked for multi-tenancy support.
 */
abstract class TenantAwareAggregateRoot extends AggregateRoot
{
    protected ?string $tenantId = null;

    /**
     * Get the tenant ID for this aggregate.
     */
    public function tenantId(): ?string
    {
        return $this->tenantId;
    }

    /**
     * Set the tenant ID (should be called during aggregate initialization).
     */
    protected function setTenantId(string $tenantId): void
    {
        $this->tenantId = $tenantId;
    }
}
