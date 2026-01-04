<?php

declare(strict_types=1);

namespace CycleBite\Catalog\CreateCategory;

use CycleBite\Identity\UserRole;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests for category creation.
 */
class CreateCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_creation_requires_authentication(): void
    {
        $response = $this->postJson('/api/v1/categories', [
            'name' => 'Breakfast',
        ]);

        $response->assertUnauthorized();
    }

    public function test_category_creation_requires_name(): void
    {
        $tenant = Tenant::factory()->create();
        $user = \App\Models\User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/categories', [
                'description' => 'Morning meals',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_category_name_cannot_be_empty(): void
    {
        $tenant = Tenant::factory()->create();
        $user = \App\Models\User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/categories', [
                'name' => '',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_category_name_cannot_exceed_255_characters(): void
    {
        $tenant = Tenant::factory()->create();
        $user = \App\Models\User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/categories', [
                'name' => str_repeat('a', 256),
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_category_description_cannot_exceed_1000_characters(): void
    {
        $tenant = Tenant::factory()->create();
        $user = \App\Models\User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/categories', [
                'name' => 'Breakfast',
                'description' => str_repeat('a', 1001),
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['description']);
    }

    public function test_sort_order_must_be_non_negative(): void
    {
        $tenant = Tenant::factory()->create();
        $user = \App\Models\User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/categories', [
                'name' => 'Breakfast',
                'sort_order' => -1,
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['sort_order']);
    }

    public function test_command_can_be_constructed(): void
    {
        $command = new CreateCategoryCommand(
            tenantId: '123456789',
            name: 'Breakfast',
            description: 'Morning meals',
            sortOrder: 1,
        );

        $this->assertEquals('123456789', $command->tenantId);
        $this->assertEquals('Breakfast', $command->name);
        $this->assertEquals('Morning meals', $command->description);
        $this->assertEquals(1, $command->sortOrder);
    }

    public function test_command_uses_default_values(): void
    {
        $command = new CreateCategoryCommand(
            tenantId: '123456789',
            name: 'Breakfast',
        );

        $this->assertNull($command->description);
        $this->assertEquals(0, $command->sortOrder);
    }
}
