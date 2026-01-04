<?php

declare(strict_types=1);

namespace Tests\Feature\Ordering;

use App\Models\User;
use App\Scopes\TenantContext;
use CycleBite\Catalog\Category;
use CycleBite\Catalog\Recipe;
use CycleBite\CustomerManagement\Customer;
use CycleBite\Ordering\Order;
use CycleBite\Ordering\OrderItem;
use CycleBite\Ordering\OrderStatus;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;

    private User $user;

    private Customer $customer;

    private Recipe $recipe;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::factory()->create();
        $this->user = User::factory()->forTenant($this->tenant)->admin()->create();
        $this->customer = Customer::factory()->forTenant($this->tenant->id)->create();

        $category = Category::factory()->forTenant($this->tenant)->create();
        $this->recipe = Recipe::factory()
            ->forTenant($this->tenant)
            ->inCategory($category)
            ->withPrice(1500)
            ->create();

        // Set tenant context
        app(TenantContext::class)->setCurrentTenantId($this->tenant->id);
    }

    // Get Order Detail Tests

    public function test_can_get_order_detail(): void
    {
        $order = Order::factory()
            ->forTenant($this->tenant->id)
            ->forCustomer($this->customer->id)
            ->placed()
            ->create();

        OrderItem::factory()
            ->for($order)
            ->forRecipe($this->recipe->id)
            ->create();

        $response = $this->actingAs($this->user)
            ->getJson("/api/v1/orders/{$order->id}");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                'type',
                'id',
                'attributes' => [
                    'status',
                    'order_date',
                    'subtotal_cents',
                    'total_cents',
                    'items',
                ],
            ],
        ]);
    }

    public function test_get_order_returns_404_for_non_existent_order(): void
    {
        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/orders/non-existent-id');

        $response->assertStatus(404);
    }

    // Get Active Orders Tests

    public function test_can_get_active_orders(): void
    {
        Order::factory()
            ->forTenant($this->tenant->id)
            ->forCustomer($this->customer->id)
            ->placed()
            ->count(3)
            ->create();

        Order::factory()
            ->forTenant($this->tenant->id)
            ->forCustomer($this->customer->id)
            ->completed()
            ->count(2)
            ->create();

        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/orders');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'type',
                    'id',
                    'attributes',
                ],
            ],
            'meta' => ['total', 'per_page'],
        ]);

        // Should only return active (non-completed, non-cancelled) orders
        $this->assertCount(3, $response->json('data'));
    }

    public function test_can_filter_orders_by_status(): void
    {
        Order::factory()
            ->forTenant($this->tenant->id)
            ->forCustomer($this->customer->id)
            ->placed()
            ->count(2)
            ->create();

        Order::factory()
            ->forTenant($this->tenant->id)
            ->forCustomer($this->customer->id)
            ->confirmed()
            ->count(3)
            ->create();

        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/orders?status=confirmed');

        $response->assertStatus(200);
        $this->assertCount(3, $response->json('data'));
    }

    // Kitchen Display Tests

    public function test_can_get_kitchen_display(): void
    {
        $today = now()->format('Y-m-d');

        Order::factory()
            ->forTenant($this->tenant->id)
            ->forCustomer($this->customer->id)
            ->placed()
            ->forDate($today)
            ->count(2)
            ->create();

        Order::factory()
            ->forTenant($this->tenant->id)
            ->forCustomer($this->customer->id)
            ->confirmed()
            ->forDate($today)
            ->count(3)
            ->create();

        Order::factory()
            ->forTenant($this->tenant->id)
            ->forCustomer($this->customer->id)
            ->inPreparation()
            ->forDate($today)
            ->count(1)
            ->create();

        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/orders/kitchen-display');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                'placed',
                'confirmed',
                'in_preparation',
                'ready',
            ],
            'meta' => ['date', 'total_orders'],
        ]);

        $this->assertEquals(6, $response->json('meta.total_orders'));
    }

    // Customer Order History Tests

    public function test_can_get_customer_order_history(): void
    {
        Order::factory()
            ->forTenant($this->tenant->id)
            ->forCustomer($this->customer->id)
            ->completed()
            ->count(5)
            ->create();

        $response = $this->actingAs($this->user)
            ->getJson("/api/v1/customers/{$this->customer->id}/orders");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'type',
                    'id',
                    'attributes',
                ],
            ],
            'meta',
        ]);

        $this->assertCount(5, $response->json('data'));
    }

    public function test_customer_order_history_respects_tenant_isolation(): void
    {
        $otherTenant = Tenant::factory()->create();
        $otherCustomer = Customer::factory()->forTenant($otherTenant->id)->create();

        Order::factory()
            ->forTenant($otherTenant->id)
            ->forCustomer($otherCustomer->id)
            ->completed()
            ->count(3)
            ->create();

        // Create orders for our tenant
        Order::factory()
            ->forTenant($this->tenant->id)
            ->forCustomer($this->customer->id)
            ->completed()
            ->count(2)
            ->create();

        $response = $this->actingAs($this->user)
            ->getJson("/api/v1/customers/{$this->customer->id}/orders");

        $response->assertStatus(200);
        $this->assertCount(2, $response->json('data'));
    }

    // Authentication Tests

    public function test_orders_require_authentication(): void
    {
        $response = $this->getJson('/api/v1/orders');

        $response->assertStatus(401);
    }

    public function test_kitchen_display_requires_authentication(): void
    {
        $response = $this->getJson('/api/v1/orders/kitchen-display');

        $response->assertStatus(401);
    }

    public function test_order_detail_requires_authentication(): void
    {
        $order = Order::factory()
            ->forTenant($this->tenant->id)
            ->forCustomer($this->customer->id)
            ->placed()
            ->create();

        $response = $this->getJson("/api/v1/orders/{$order->id}");

        $response->assertStatus(401);
    }

    public function test_customer_order_history_requires_authentication(): void
    {
        $response = $this->getJson("/api/v1/customers/{$this->customer->id}/orders");

        $response->assertStatus(401);
    }
}
