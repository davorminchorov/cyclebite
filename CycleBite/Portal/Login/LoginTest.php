<?php

declare(strict_types=1);

namespace CycleBite\Portal\Login;

use CycleBite\CustomerManagement\Customer;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Tests for customer portal login.
 */
class LoginTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::factory()->create();
    }

    public function test_customer_can_login_with_valid_credentials(): void
    {
        $customer = Customer::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/login", [
            'email' => 'customer@example.com',
            'password' => 'password123',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'type',
                    'attributes' => [
                        'customer_id',
                        'token',
                        'expires_at',
                    ],
                ],
            ]);
    }

    public function test_login_fails_with_invalid_email(): void
    {
        Customer::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/login", [
            'email' => 'wrong@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'errors' => [
                    [
                        'status' => '401',
                        'title' => 'Authentication Failed',
                        'detail' => 'Invalid credentials.',
                    ],
                ],
            ]);
    }

    public function test_login_fails_with_invalid_password(): void
    {
        Customer::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/login", [
            'email' => 'customer@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'errors' => [
                    [
                        'status' => '401',
                        'title' => 'Authentication Failed',
                        'detail' => 'Invalid credentials.',
                    ],
                ],
            ]);
    }

    public function test_login_fails_for_customer_without_password(): void
    {
        Customer::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'customer@example.com',
            'password' => null,
        ]);

        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/login", [
            'email' => 'customer@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'errors' => [
                    [
                        'status' => '401',
                        'title' => 'Authentication Failed',
                        'detail' => 'Account not activated. Please register first.',
                    ],
                ],
            ]);
    }

    public function test_login_fails_for_deleted_customer(): void
    {
        $customer = Customer::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
        ]);

        $customer->delete();

        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/login", [
            'email' => 'customer@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(401);
    }

    public function test_login_requires_email(): void
    {
        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/login", [
            'password' => 'password123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_login_requires_password(): void
    {
        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/login", [
            'email' => 'customer@example.com',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }
}
