<?php

declare(strict_types=1);

namespace CycleBite\Portal\UpdateDietaryProfile;

use CycleBite\CustomerManagement\Customer;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Tests for updating customer dietary profile through the portal.
 */
class UpdateDietaryProfileTest extends TestCase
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
            'password' => Hash::make('password123'),
            'allergens' => ['peanuts'],
            'dietary_patterns' => ['vegetarian'],
        ]);
    }

    public function test_authenticated_customer_can_update_allergens(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->putJson("/api/v1/portal/{$this->tenant->id}/profile/dietary", [
            'allergens' => ['peanuts', 'shellfish', 'dairy'],
        ]);

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'type' => 'customers',
                    'attributes' => [
                        'message' => 'Dietary profile updated successfully.',
                    ],
                ],
            ]);
    }

    public function test_authenticated_customer_can_update_dietary_patterns(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->putJson("/api/v1/portal/{$this->tenant->id}/profile/dietary", [
            'dietary_patterns' => ['vegan', 'gluten-free'],
        ]);

        $response->assertOk();
    }

    public function test_authenticated_customer_can_update_special_instructions(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->putJson("/api/v1/portal/{$this->tenant->id}/profile/dietary", [
            'special_instructions' => 'Please ensure all food is prepared on separate surfaces.',
        ]);

        $response->assertOk();
    }

    public function test_authenticated_customer_can_update_all_dietary_fields(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->putJson("/api/v1/portal/{$this->tenant->id}/profile/dietary", [
            'allergens' => ['nuts', 'soy'],
            'dietary_patterns' => ['kosher'],
            'special_instructions' => 'Keep kosher dietary laws.',
        ]);

        $response->assertOk();
    }

    public function test_authenticated_customer_can_clear_allergens(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->putJson("/api/v1/portal/{$this->tenant->id}/profile/dietary", [
            'allergens' => [],
        ]);

        $response->assertOk();
    }

    public function test_special_instructions_cannot_exceed_max_length(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->putJson("/api/v1/portal/{$this->tenant->id}/profile/dietary", [
            'special_instructions' => str_repeat('a', 1001),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['special_instructions']);
    }

    public function test_unauthenticated_customer_cannot_update_dietary_profile(): void
    {
        $response = $this->putJson("/api/v1/portal/{$this->tenant->id}/profile/dietary", [
            'allergens' => ['peanuts'],
        ]);

        $response->assertStatus(401);
    }
}
