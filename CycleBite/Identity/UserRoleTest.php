<?php

declare(strict_types=1);

namespace CycleBite\Identity;

use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    public function test_admin_has_all_permissions(): void
    {
        $role = UserRole::Admin;

        $this->assertTrue($role->hasPermission('tenant.manage'));
        $this->assertTrue($role->hasPermission('users.manage'));
        $this->assertTrue($role->hasPermission('users.invite'));
        $this->assertTrue($role->hasPermission('menus.create'));
        $this->assertTrue($role->hasPermission('menus.approve'));
        $this->assertTrue($role->hasPermission('orders.manage'));
        $this->assertTrue($role->hasPermission('reports.view'));
    }

    public function test_menu_manager_has_menu_permissions(): void
    {
        $role = UserRole::MenuManager;

        $this->assertTrue($role->hasPermission('menus.create'));
        $this->assertTrue($role->hasPermission('menus.edit'));
        $this->assertTrue($role->hasPermission('menus.approve'));
        $this->assertTrue($role->hasPermission('recipes.manage'));
        $this->assertFalse($role->hasPermission('users.manage'));
        $this->assertFalse($role->hasPermission('orders.manage'));
    }

    public function test_sales_manager_has_customer_permissions(): void
    {
        $role = UserRole::SalesManager;

        $this->assertTrue($role->hasPermission('customers.manage'));
        $this->assertTrue($role->hasPermission('orders.manage'));
        $this->assertTrue($role->hasPermission('orders.view'));
        $this->assertFalse($role->hasPermission('menus.create'));
        $this->assertFalse($role->hasPermission('users.manage'));
    }

    public function test_kitchen_staff_has_limited_permissions(): void
    {
        $role = UserRole::KitchenStaff;

        $this->assertTrue($role->hasPermission('orders.view'));
        $this->assertTrue($role->hasPermission('menus.view'));
        $this->assertFalse($role->hasPermission('orders.manage'));
        $this->assertFalse($role->hasPermission('menus.create'));
        $this->assertFalse($role->hasPermission('users.manage'));
    }

    public function test_admin_can_manage_users(): void
    {
        $this->assertTrue(UserRole::Admin->canManageUsers());
        $this->assertFalse(UserRole::MenuManager->canManageUsers());
        $this->assertFalse(UserRole::SalesManager->canManageUsers());
        $this->assertFalse(UserRole::KitchenStaff->canManageUsers());
    }

    public function test_admin_can_invite_users(): void
    {
        $this->assertTrue(UserRole::Admin->canInviteUsers());
        $this->assertFalse(UserRole::MenuManager->canInviteUsers());
        $this->assertFalse(UserRole::SalesManager->canInviteUsers());
        $this->assertFalse(UserRole::KitchenStaff->canInviteUsers());
    }

    public function test_role_labels(): void
    {
        $this->assertEquals('Administrator', UserRole::Admin->label());
        $this->assertEquals('Menu Manager', UserRole::MenuManager->label());
        $this->assertEquals('Sales Manager', UserRole::SalesManager->label());
        $this->assertEquals('Kitchen Staff', UserRole::KitchenStaff->label());
    }

    public function test_role_values(): void
    {
        $this->assertEquals('admin', UserRole::Admin->value);
        $this->assertEquals('menu_manager', UserRole::MenuManager->value);
        $this->assertEquals('sales_manager', UserRole::SalesManager->value);
        $this->assertEquals('kitchen_staff', UserRole::KitchenStaff->value);
    }
}
