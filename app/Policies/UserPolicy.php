<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

/**
 * Policy for user authorization.
 *
 * Controls access to user-related operations.
 */
class UserPolicy
{
    /**
     * Determine whether the current user can view any users.
     * Users can view the staff directory in their tenant.
     */
    public function viewAny(User $user): bool
    {
        return $user->tenant_id !== null;
    }

    /**
     * Determine whether the current user can view the target user.
     * Users can view other users in the same tenant.
     */
    public function view(User $user, User $targetUser): bool
    {
        return $user->tenant_id === $targetUser->tenant_id;
    }

    /**
     * Determine whether the current user can create users (invite).
     * Only admins and menu managers can invite users.
     */
    public function create(User $user): bool
    {
        return $user->role->canInviteUsers();
    }

    /**
     * Determine whether the current user can update the target user.
     * Admins can update any user in their tenant.
     * Users can update their own profile.
     */
    public function update(User $user, User $targetUser): bool
    {
        if ($user->id === $targetUser->id) {
            return true;
        }

        return $user->tenant_id === $targetUser->tenant_id && $user->role->canManageUsers();
    }

    /**
     * Determine whether the current user can delete (deactivate) the target user.
     * Only admins can deactivate users, and users cannot deactivate themselves.
     */
    public function delete(User $user, User $targetUser): bool
    {
        if ($user->id === $targetUser->id) {
            return false;
        }

        return $user->tenant_id === $targetUser->tenant_id && $user->role->canManageUsers();
    }

    /**
     * Determine whether the current user can restore the target user.
     */
    public function restore(User $user, User $targetUser): bool
    {
        return $user->tenant_id === $targetUser->tenant_id && $user->role->canManageUsers();
    }

    /**
     * Determine whether the current user can permanently delete the target user.
     */
    public function forceDelete(User $user, User $targetUser): bool
    {
        return false;
    }

    /**
     * Determine whether the current user can invite users.
     */
    public function invite(User $user): bool
    {
        return $user->role->canInviteUsers();
    }

    /**
     * Determine whether the current user can assign roles.
     * Only admins can assign roles.
     */
    public function assignRole(User $user, User $targetUser): bool
    {
        if ($user->id === $targetUser->id) {
            return false;
        }

        return $user->tenant_id === $targetUser->tenant_id && $user->role->canManageUsers();
    }

    /**
     * Determine whether the current user can view their own permissions.
     */
    public function viewPermissions(User $user): bool
    {
        return true;
    }
}
