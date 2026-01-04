<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalProfile;

use CycleBite\CustomerManagement\Customer;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Tests for getting customer portal profile.
 */
class GetPortalProfileTest extends TestCase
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
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+1234567890',
            'address' => '123 Main St',
            'allergens' => ['peanuts', 'shellfish'],
            'dietary_patterns' => ['vegetarian'],
        ]);
    }

    public function test_authenticated_customer_can_get_profile(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->getJson("/api/v1/portal/{$this->tenant->id}/profile");

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'type' => 'customers',
                    'id' => $this->customer->id,
                    'attributes' => [
                        'name' => 'John Doe',
                        'email' => 'john@example.com',
                        'phone' => '+1234567890',
                        'address' => '123 Main St',
                        'allergens' => ['peanuts', 'shellfish'],
                        'dietary_patterns' => ['vegetarian'],
                    ],
                ],
            ]);
    }

    public function test_unauthenticated_customer_cannot_get_profile(): void
    {
        $response = $this->getJson("/api/v1/portal/{$this->tenant->id}/profile");

        $response->assertStatus(401);
    }
}
