<?php

declare(strict_types=1);

namespace CycleBite\Portal\Register;

use CycleBite\CustomerManagement\Customer;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Tests for customer portal registration.
 */
class RegisterTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::factory()->create();
    }

    public function test_customer_can_register(): void
    {
        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/register", [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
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

        $this->assertDatabaseHas('customers', [
            'tenant_id' => $this->tenant->id,
            'email' => 'john@example.com',
            'name' => 'John Doe',
        ]);
    }

    public function test_existing_customer_without_password_can_register(): void
    {
        Customer::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'existing@example.com',
            'password' => null,
        ]);

        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/register", [
            'name' => 'Updated Name',
            'email' => 'existing@example.com',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertCreated();

        $customer = Customer::where('email', 'existing@example.com')->first();
        $this->assertNotNull($customer->password);
        $this->assertEquals('Updated Name', $customer->name);
    }

    public function test_registration_fails_for_existing_customer_with_password(): void
    {
        Customer::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'existing@example.com',
            'password' => Hash::make('existingpassword'),
        ]);

        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/register", [
            'name' => 'John Doe',
            'email' => 'existing@example.com',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'errors' => [
                    [
                        'status' => '422',
                        'title' => 'Registration Failed',
                        'detail' => 'An account with this email already exists. Please login instead.',
                    ],
                ],
            ]);
    }

    public function test_registration_requires_name(): void
    {
        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/register", [
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_registration_requires_email(): void
    {
        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/register", [
            'name' => 'John Doe',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_registration_requires_valid_email(): void
    {
        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/register", [
            'name' => 'John Doe',
            'email' => 'invalid-email',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_registration_requires_password_confirmation(): void
    {
        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/register", [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    public function test_registration_requires_minimum_password_length(): void
    {
        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/register", [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    public function test_registration_accepts_optional_phone(): void
    {
        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/register", [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '+1234567890',
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('customers', [
            'email' => 'john@example.com',
            'phone' => '+1234567890',
        ]);
    }
}
