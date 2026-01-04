<?php

declare(strict_types=1);

namespace CycleBite\Identity\Register;

use App\Models\User;
use CycleBite\Identity\UserRole;
use CycleBite\Identity\UserStatus;
use CycleBite\Tenant\BillingStatus;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_requires_name(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'email' => 'test@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_register_requires_email(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Test User',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_register_requires_valid_email(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Test User',
            'email' => 'not-an-email',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_register_requires_password(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['password']);
    }

    public function test_register_requires_password_confirmation(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Password123',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['password']);
    }

    public function test_register_requires_password_minimum_length(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['password']);
    }

    public function test_register_fails_with_existing_email(): void
    {
        $tenant = Tenant::factory()->create();
        User::factory()->forTenant($tenant->id)->create([
            'email' => 'existing@example.com',
        ]);

        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Test User',
            'email' => 'existing@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonPath('errors.0.detail', 'An account with this email already exists.');
    }

    public function test_successful_registration_creates_user_and_tenant(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertCreated();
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

        // Verify user was created
        $this->assertDatabaseHas('users', [
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'role' => UserRole::Admin->value,
            'status' => UserStatus::Active->value,
        ]);

        // Verify tenant was created
        $this->assertDatabaseHas('tenants', [
            'billing_status' => BillingStatus::Trial->value,
        ]);
    }

    public function test_successful_registration_returns_auth_token(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertCreated();

        $token = $response->json('data.attributes.token');
        $this->assertNotEmpty($token);
        $this->assertStringContainsString('|', $token); // Sanctum token format
    }

    public function test_command_can_be_constructed(): void
    {
        $command = new RegisterCommand(
            name: 'Test User',
            email: 'test@example.com',
            password: 'Password123',
            ipAddress: '127.0.0.1',
            userAgent: 'Test Agent',
        );

        $this->assertEquals('Test User', $command->name);
        $this->assertEquals('test@example.com', $command->email);
        $this->assertEquals('Password123', $command->password);
        $this->assertEquals('127.0.0.1', $command->ipAddress);
        $this->assertEquals('Test Agent', $command->userAgent);
    }
}
