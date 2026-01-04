<?php

declare(strict_types=1);

namespace CycleBite\Identity\Login;

use App\Models\User;
use CycleBite\Identity\UserRole;
use CycleBite\Identity\UserStatus;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_requires_email(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'password' => 'password',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_login_requires_password(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['password']);
    }

    public function test_login_requires_valid_email(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'not-an-email',
            'password' => 'password',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $tenant = Tenant::factory()->create();
        User::factory()->forTenant($tenant->id)->create([
            'email' => 'test@example.com',
            'password' => Hash::make('correct-password'),
            'status' => UserStatus::Active,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertUnauthorized();
    }

    public function test_login_fails_for_inactive_user(): void
    {
        $tenant = Tenant::factory()->create();
        User::factory()->forTenant($tenant->id)->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'status' => UserStatus::Pending,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $response->assertUnauthorized();
    }

    public function test_successful_login_returns_token(): void
    {
        $tenant = Tenant::factory()->create();
        User::factory()->forTenant($tenant->id)->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'status' => UserStatus::Active,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                'type',
                'id',
                'attributes' => [
                    'token',
                    'expires_at',
                    'tenant_id',
                ],
            ],
        ]);
    }

    public function test_command_can_be_constructed(): void
    {
        $command = new LoginCommand(
            email: 'test@example.com',
            password: 'password',
            ipAddress: '127.0.0.1',
            userAgent: 'Test Agent',
        );

        $this->assertEquals('test@example.com', $command->email);
        $this->assertEquals('password', $command->password);
        $this->assertEquals('127.0.0.1', $command->ipAddress);
        $this->assertEquals('Test Agent', $command->userAgent);
    }
}
