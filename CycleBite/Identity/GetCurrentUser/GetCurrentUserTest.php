<?php

declare(strict_types=1);

namespace CycleBite\Identity\GetCurrentUser;

use App\Models\User;
use CycleBite\Identity\UserRole;
use CycleBite\Identity\UserStatus;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GetCurrentUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_requires_authentication(): void
    {
        $response = $this->getJson('/api/v1/auth/me');

        $response->assertUnauthorized();
    }

    public function test_returns_current_user_data(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'role' => UserRole::Admin,
            'status' => UserStatus::Active,
        ]);

        $response = $this->actingAs($user)
            ->getJson('/api/v1/auth/me');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'type',
                    'id',
                    'attributes' => [
                        'name',
                        'email',
                        'role',
                        'tenant_id',
                    ],
                ],
            ])
            ->assertJson([
                'data' => [
                    'type' => 'users',
                    'id' => $user->id,
                    'attributes' => [
                        'name' => 'John Doe',
                        'email' => 'john@example.com',
                        'role' => 'admin',
                        'tenant_id' => $tenant->id,
                    ],
                ],
            ]);
    }

    public function test_returns_user_without_tenant(): void
    {
        $user = User::factory()->create([
            'tenant_id' => null,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'role' => UserRole::Admin,
            'status' => UserStatus::Active,
        ]);

        $response = $this->actingAs($user)
            ->getJson('/api/v1/auth/me');

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'attributes' => [
                        'tenant_id' => null,
                    ],
                ],
            ]);
    }
}
