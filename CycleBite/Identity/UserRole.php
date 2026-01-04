<?php

declare(strict_types=1);

namespace CycleBite\Identity;

/**
 * User roles within a tenant.
 */
enum UserRole: string
{
    case Admin = 'admin';
    case MenuManager = 'menu_manager';
    case SalesManager = 'sales_manager';
    case KitchenStaff = 'kitchen_staff';

    /**
     * Get the display label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::MenuManager => 'Menu Manager',
            self::SalesManager => 'Sales Manager',
            self::KitchenStaff => 'Kitchen Staff',
        };
    }

    /**
     * Get the permissions for this role.
     *
     * @return array<string>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::Admin => [
                'tenant.manage',
                'users.manage',
                'users.invite',
                'menus.create',
                'menus.edit',
                'menus.approve',
                'menus.publish',
                'recipes.manage',
                'categories.manage',
                'customers.manage',
                'orders.manage',
                'orders.view',
                'reports.view',
            ],
            self::MenuManager => [
                'menus.create',
                'menus.edit',
                'menus.approve',
                'menus.publish',
                'recipes.manage',
                'categories.manage',
                'reports.view',
            ],
            self::SalesManager => [
                'customers.manage',
                'orders.manage',
                'orders.view',
                'reports.view',
            ],
            self::KitchenStaff => [
                'orders.view',
                'menus.view',
            ],
        };
    }

    /**
     * Check if this role has a specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions(), true);
    }

    /**
     * Check if this role can manage other users.
     */
    public function canManageUsers(): bool
    {
        return $this->hasPermission('users.manage');
    }

    /**
     * Check if this role can invite new users.
     */
    public function canInviteUsers(): bool
    {
        return $this->hasPermission('users.invite') || $this->hasPermission('users.manage');
    }
}
