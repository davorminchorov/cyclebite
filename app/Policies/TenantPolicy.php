<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use CycleBite\Tenant\Tenant;

/**
 * Policy for tenant authorization.
 *
 * Controls access to tenant-related operations.
 */
class TenantPolicy
{
    /**
     * Determine whether the user can view any tenants.
     * Only system-level admins could view all tenants (future feature).
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the tenant.
     * Users can view their own tenant.
     */
    public function view(User $user, Tenant $tenant): bool
    {
        return $user->tenant_id === $tenant->id;
    }

    /**
     * Determine whether the user can create tenants.
     * Tenant registration is handled by the RegisterTenant command.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the tenant.
     * Only admins of the tenant can update it.
     */
    public function update(User $user, Tenant $tenant): bool
    {
        return $user->tenant_id === $tenant->id && $user->role->canManageUsers();
    }

    /**
     * Determine whether the user can delete the tenant.
     * Tenant deletion requires special handling (not implemented).
     */
    public function delete(User $user, Tenant $tenant): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the tenant.
     */
    public function restore(User $user, Tenant $tenant): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the tenant.
     */
    public function forceDelete(User $user, Tenant $tenant): bool
    {
        return false;
    }

    /**
     * Determine whether the user can manage tenant settings.
     */
    public function manageSettings(User $user, Tenant $tenant): bool
    {
        return $user->tenant_id === $tenant->id && $user->role->canManageUsers();
    }
}
