<?php

declare(strict_types=1);

namespace App\Scopes;

/**
 * Service to manage the current tenant context.
 *
 * This is a singleton that holds the current tenant ID for the request lifecycle.
 * Set via middleware, used by TenantScope and command handlers.
 */
class TenantContext
{
    private ?string $tenantId = null;

    /**
     * Set the current tenant ID.
     */
    public function setCurrentTenantId(?string $tenantId): void
    {
        $this->tenantId = $tenantId;
    }

    /**
     * Get the current tenant ID.
     */
    public function getCurrentTenantId(): ?string
    {
        return $this->tenantId;
    }

    /**
     * Alias for getCurrentTenantId().
     */
    public function getTenantId(): ?string
    {
        return $this->tenantId;
    }

    /**
     * Check if a tenant context is set.
     */
    public function hasTenant(): bool
    {
        return $this->tenantId !== null;
    }

    /**
     * Clear the current tenant context.
     */
    public function clear(): void
    {
        $this->tenantId = null;
    }

    /**
     * Execute a callback within a specific tenant context.
     *
     * @template T
     *
     * @param callable(): T $callback
     *
     * @return T
     */
    public function runAs(string $tenantId, callable $callback): mixed
    {
        $previousTenantId = $this->tenantId;
        $this->tenantId = $tenantId;

        try {
            return $callback();
        } finally {
            $this->tenantId = $previousTenantId;
        }
    }

    /**
     * Execute a callback without any tenant context.
     *
     * @template T
     *
     * @param callable(): T $callback
     *
     * @return T
     */
    public function runWithoutTenant(callable $callback): mixed
    {
        $previousTenantId = $this->tenantId;
        $this->tenantId = null;

        try {
            return $callback();
        } finally {
            $this->tenantId = $previousTenantId;
        }
    }
}
