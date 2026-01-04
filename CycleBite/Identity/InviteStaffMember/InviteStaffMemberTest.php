<?php

declare(strict_types=1);

namespace CycleBite\Identity\InviteStaffMember;

use App\Models\User;
use CycleBite\Identity\UserRole;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class InviteStaffMemberTest extends TestCase
{
    use RefreshDatabase;

    public function test_invite_requires_authentication(): void
    {
        $response = $this->postJson('/api/v1/staff/invite', [
            'email' => 'newuser@example.com',
            'name' => 'New User',
            'role' => 'kitchen_staff',
        ]);

        $response->assertUnauthorized();
    }

    public function test_invite_requires_email(): void
    {
        $tenant = Tenant::factory()->create();
        $admin = User::factory()->admin()->forTenant($tenant->id)->create();
        Sanctum::actingAs($admin);

        $response = $this->postJson('/api/v1/staff/invite', [
            'name' => 'New User',
            'role' => 'kitchen_staff',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_invite_requires_name(): void
    {
        $tenant = Tenant::factory()->create();
        $admin = User::factory()->admin()->forTenant($tenant->id)->create();
        Sanctum::actingAs($admin);

        $response = $this->postJson('/api/v1/staff/invite', [
            'email' => 'newuser@example.com',
            'role' => 'kitchen_staff',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_invite_requires_valid_role(): void
    {
        $tenant = Tenant::factory()->create();
        $admin = User::factory()->admin()->forTenant($tenant->id)->create();
        Sanctum::actingAs($admin);

        $response = $this->postJson('/api/v1/staff/invite', [
            'email' => 'newuser@example.com',
            'name' => 'New User',
            'role' => 'invalid_role',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['role']);
    }

    public function test_kitchen_staff_cannot_invite_users(): void
    {
        $tenant = Tenant::factory()->create();
        $kitchenStaff = User::factory()->kitchenStaff()->forTenant($tenant->id)->create();
        Sanctum::actingAs($kitchenStaff);

        $response = $this->postJson('/api/v1/staff/invite', [
            'email' => 'newuser@example.com',
            'name' => 'New User',
            'role' => 'kitchen_staff',
        ]);

        $response->assertForbidden();
    }

    public function test_admin_can_invite_users(): void
    {
        $tenant = Tenant::factory()->create();
        $admin = User::factory()->admin()->forTenant($tenant->id)->create();
        Sanctum::actingAs($admin);

        $response = $this->postJson('/api/v1/staff/invite', [
            'email' => 'newuser@example.com',
            'name' => 'New User',
            'role' => 'kitchen_staff',
        ]);

        $response->assertCreated();
        $response->assertJsonStructure([
            'data' => [
                'type',
                'id',
                'attributes' => [
                    'invitation_sent',
                ],
            ],
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'newuser@example.com',
            'name' => 'New User',
            'tenant_id' => $tenant->id,
            'status' => 'pending',
        ]);
    }

    public function test_cannot_invite_duplicate_email_in_same_tenant(): void
    {
        $tenant = Tenant::factory()->create();
        $admin = User::factory()->admin()->forTenant($tenant->id)->create();
        User::factory()->forTenant($tenant->id)->create([
            'email' => 'existing@example.com',
        ]);
        Sanctum::actingAs($admin);

        $response = $this->postJson('/api/v1/staff/invite', [
            'email' => 'existing@example.com',
            'name' => 'Another User',
            'role' => 'kitchen_staff',
        ]);

        $response->assertUnprocessable();
    }

    public function test_command_can_be_constructed(): void
    {
        $command = new InviteStaffMemberCommand(
            tenantId: 'tenant-123',
            email: 'test@example.com',
            name: 'Test User',
            role: UserRole::MenuManager,
            invitedBy: 'admin-123',
        );

        $this->assertEquals('tenant-123', $command->tenantId);
        $this->assertEquals('test@example.com', $command->email);
        $this->assertEquals('Test User', $command->name);
        $this->assertEquals(UserRole::MenuManager, $command->role);
        $this->assertEquals('admin-123', $command->invitedBy);
    }
}
