<?php

declare(strict_types=1);

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Global scope to filter queries by the current tenant.
 *
 * Apply this scope to models that belong to a tenant:
 * ```php
 * protected static function booted(): void
 * {
 *     static::addGlobalScope(app(TenantScope::class));
 * }
 * ```
 */
class TenantScope implements Scope
{
    public function __construct(
        private TenantContext $tenantContext,
    ) {
    }

    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        if ($tenantId = $this->tenantContext->getCurrentTenantId()) {
            $builder->where($model->getTable().'.tenant_id', $tenantId);
        }
    }

    /**
     * Extend the query builder with tenant-related methods.
     */
    public function extend(Builder $builder): void
    {
        $builder->macro('withoutTenant', function (Builder $builder) {
            return $builder->withoutGlobalScope(TenantScope::class);
        });

        $builder->macro('forTenant', function (Builder $builder, string $tenantId) {
            return $builder->withoutGlobalScope(TenantScope::class)
                ->where($builder->getModel()->getTable().'.tenant_id', $tenantId);
        });
    }
}
