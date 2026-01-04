<?php

declare(strict_types=1);

namespace CycleBite\Portal\UpdateProfile;

use CycleBite\CustomerManagement\Customer;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Tests for updating customer profile through the portal.
 */
class UpdateProfileTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;

    private Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::factory()->create();
        $this->customer = Customer::factory()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'John Doe',
            'phone' => '+1234567890',
            'address' => '123 Main St',
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_authenticated_customer_can_update_name(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->patchJson("/api/v1/portal/{$this->tenant->id}/profile", [
            'name' => 'Jane Doe',
        ]);

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'type' => 'customers',
                    'attributes' => [
                        'message' => 'Profile updated successfully.',
                    ],
                ],
            ]);
    }

    public function test_authenticated_customer_can_update_phone(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->patchJson("/api/v1/portal/{$this->tenant->id}/profile", [
            'phone' => '+9876543210',
        ]);

        $response->assertOk();
    }

    public function test_authenticated_customer_can_update_address(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->patchJson("/api/v1/portal/{$this->tenant->id}/profile", [
            'address' => '456 New St, Suite 100',
        ]);

        $response->assertOk();
    }

    public function test_authenticated_customer_can_update_multiple_fields(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->patchJson("/api/v1/portal/{$this->tenant->id}/profile", [
            'name' => 'Jane Doe',
            'phone' => '+9876543210',
            'address' => '456 New St',
        ]);

        $response->assertOk();
    }

    public function test_authenticated_customer_can_clear_phone(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->patchJson("/api/v1/portal/{$this->tenant->id}/profile", [
            'phone' => null,
        ]);

        $response->assertOk();
    }

    public function test_name_cannot_exceed_max_length(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->patchJson("/api/v1/portal/{$this->tenant->id}/profile", [
            'name' => str_repeat('a', 256),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_unauthenticated_customer_cannot_update_profile(): void
    {
        $response = $this->patchJson("/api/v1/portal/{$this->tenant->id}/profile", [
            'name' => 'Jane Doe',
        ]);

        $response->assertStatus(401);
    }
}
