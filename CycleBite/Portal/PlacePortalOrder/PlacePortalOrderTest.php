<?php

declare(strict_types=1);

namespace CycleBite\Portal\PlacePortalOrder;

use CycleBite\Catalog\Recipe;
use CycleBite\CustomerManagement\Customer;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Tests for placing orders through the portal.
 */
class PlacePortalOrderTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;

    private Customer $customer;

    private Recipe $recipe;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::factory()->create();
        $this->customer = Customer::factory()->create([
            'tenant_id' => $this->tenant->id,
            'password' => Hash::make('password123'),
        ]);
        $this->recipe = Recipe::factory()->create([
            'tenant_id' => $this->tenant->id,
            'base_price_cents' => 1500,
        ]);
    }

    public function test_authenticated_customer_can_place_order(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/orders", [
            'order_date' => now()->addDay()->toDateString(),
            'items' => [
                [
                    'recipe_id' => $this->recipe->id,
                    'quantity' => 2,
                ],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'type',
                    'id',
                    'attributes' => [
                        'total_cents',
                        'message',
                    ],
                ],
            ]);

        $this->assertEquals(3000, $response->json('data.attributes.total_cents'));
    }

    public function test_order_with_notes(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/orders", [
            'order_date' => now()->addDay()->toDateString(),
            'items' => [
                [
                    'recipe_id' => $this->recipe->id,
                    'quantity' => 1,
                ],
            ],
            'notes' => 'Please deliver to the back entrance.',
        ]);

        $response->assertCreated();
    }

    public function test_order_fails_without_items(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/orders", [
            'order_date' => now()->addDay()->toDateString(),
            'items' => [],
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['items']);
    }

    public function test_order_fails_with_past_date(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/orders", [
            'order_date' => now()->subDay()->toDateString(),
            'items' => [
                [
                    'recipe_id' => $this->recipe->id,
                    'quantity' => 1,
                ],
            ],
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['order_date']);
    }

    public function test_order_fails_with_invalid_recipe(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/orders", [
            'order_date' => now()->addDay()->toDateString(),
            'items' => [
                [
                    'recipe_id' => 'invalid-recipe-id',
                    'quantity' => 1,
                ],
            ],
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'errors' => [
                    [
                        'status' => '422',
                        'title' => 'Order Failed',
                    ],
                ],
            ]);
    }

    public function test_order_fails_with_invalid_quantity(): void
    {
        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/orders", [
            'order_date' => now()->addDay()->toDateString(),
            'items' => [
                [
                    'recipe_id' => $this->recipe->id,
                    'quantity' => 0,
                ],
            ],
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['items.0.quantity']);
    }

    public function test_unauthenticated_customer_cannot_place_order(): void
    {
        $response = $this->postJson("/api/v1/portal/{$this->tenant->id}/orders", [
            'order_date' => now()->addDay()->toDateString(),
            'items' => [
                [
                    'recipe_id' => $this->recipe->id,
                    'quantity' => 1,
                ],
            ],
        ]);

        $response->assertStatus(401);
    }
}
