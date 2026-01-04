<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalMenus;

use CycleBite\CustomerManagement\Customer;
use CycleBite\MenuPlanning\CycleMenu;
use CycleBite\MenuPlanning\MenuStatus;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Tests for getting portal menus.
 */
class GetPortalMenusTest extends TestCase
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

    public function test_authenticated_customer_can_get_menus(): void
    {
        CycleMenu::factory()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Summer Menu',
            'status' => MenuStatus::Published,
        ]);

        CycleMenu::factory()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Winter Menu',
            'status' => MenuStatus::Published,
        ]);

        // Draft menu should not appear
        CycleMenu::factory()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Draft Menu',
            'status' => MenuStatus::Draft,
        ]);

        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->getJson("/api/v1/portal/{$this->tenant->id}/menus");

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'subscribed_menu',
                    'available_menus',
                ],
            ]);

        $data = $response->json('data');
        $this->assertCount(2, $data['available_menus']);
    }

    public function test_customer_can_see_subscribed_menu(): void
    {
        $menu = CycleMenu::factory()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'My Menu',
            'status' => MenuStatus::Published,
        ]);

        $this->customer->update(['cycle_menu_id' => $menu->id]);

        Sanctum::actingAs($this->customer, ['portal:*']);

        $response = $this->getJson("/api/v1/portal/{$this->tenant->id}/menus");

        $response->assertOk();

        $data = $response->json('data');
        $this->assertNotNull($data['subscribed_menu']);
        $this->assertEquals($menu->id, $data['subscribed_menu']['id']);
    }

    public function test_unauthenticated_customer_cannot_get_menus(): void
    {
        $response = $this->getJson("/api/v1/portal/{$this->tenant->id}/menus");

        $response->assertStatus(401);
    }
}
