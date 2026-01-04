<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalOrders;

use CycleBite\CustomerManagement\Customer;
use CycleBite\Ordering\Order;
use CycleBite\Ordering\OrderStatus;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Tests for getting portal orders.
 */
class GetPortalOrdersTest extends TestCase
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
        ]);
    }

    public function test_authenticated_customer_can_get_orders(): void
    {
        Order::factory()->count(3)->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $this->customer->id,
            'status' => OrderStatus::Placed,
        ]);

        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->getJson("/api/v1/portal/{$this->tenant->id}/orders");

        $response->assertOk()
            ->assertJsonStructure([
                'data',
                'meta' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
                'links',
            ]);

        $this->assertCount(3, $response->json('data'));
    }

    public function test_customer_only_sees_own_orders(): void
    {
        // Create orders for our customer
        Order::factory()->count(2)->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $this->customer->id,
        ]);

        // Create orders for another customer
        $otherCustomer = Customer::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);
        Order::factory()->count(3)->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $otherCustomer->id,
        ]);

        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->getJson("/api/v1/portal/{$this->tenant->id}/orders");

        $response->assertOk();
        $this->assertCount(2, $response->json('data'));
    }

    public function test_orders_are_paginated(): void
    {
        Order::factory()->count(20)->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $this->customer->id,
        ]);

        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->getJson("/api/v1/portal/{$this->tenant->id}/orders?per_page=5");

        $response->assertOk();
        $this->assertCount(5, $response->json('data'));
        $this->assertEquals(20, $response->json('meta.total'));
        $this->assertEquals(4, $response->json('meta.last_page'));
    }

    public function test_unauthenticated_customer_cannot_get_orders(): void
    {
        $response = $this->getJson("/api/v1/portal/{$this->tenant->id}/orders");

        $response->assertStatus(401);
    }
}
