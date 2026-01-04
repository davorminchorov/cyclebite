<?php

declare(strict_types=1);

namespace CycleBite\Catalog\CreateRecipe;

use CycleBite\Catalog\Category;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests for recipe creation.
 */
class CreateRecipeTest extends TestCase
{
    use RefreshDatabase;

    public function test_recipe_creation_requires_authentication(): void
    {
        $response = $this->postJson('/api/v1/recipes', [
            'name' => 'Grilled Chicken',
            'category_id' => '12345',
        ]);

        $response->assertUnauthorized();
    }

    public function test_recipe_creation_requires_category_id(): void
    {
        $tenant = Tenant::factory()->create();
        $user = \App\Models\User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/recipes', [
                'name' => 'Grilled Chicken',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['category_id']);
    }

    public function test_recipe_creation_requires_name(): void
    {
        $tenant = Tenant::factory()->create();
        $user = \App\Models\User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/recipes', [
                'category_id' => '12345',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_recipe_name_cannot_be_empty(): void
    {
        $tenant = Tenant::factory()->create();
        $user = \App\Models\User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/recipes', [
                'category_id' => '12345',
                'name' => '',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_recipe_price_must_be_non_negative(): void
    {
        $tenant = Tenant::factory()->create();
        $user = \App\Models\User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/recipes', [
                'category_id' => '12345',
                'name' => 'Grilled Chicken',
                'base_price_cents' => -100,
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['base_price_cents']);
    }

    public function test_currency_must_be_three_characters(): void
    {
        $tenant = Tenant::factory()->create();
        $user = \App\Models\User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/recipes', [
                'category_id' => '12345',
                'name' => 'Grilled Chicken',
                'currency' => 'US',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['currency']);
    }

    public function test_command_can_be_constructed(): void
    {
        $command = new CreateRecipeCommand(
            tenantId: '123456789',
            categoryId: '987654321',
            name: 'Grilled Chicken',
            description: 'Juicy grilled chicken breast',
            basePriceCents: 1299,
            currency: 'USD',
            allergens: ['gluten', 'dairy'],
            dietaryPatterns: ['keto'],
        );

        $this->assertEquals('123456789', $command->tenantId);
        $this->assertEquals('987654321', $command->categoryId);
        $this->assertEquals('Grilled Chicken', $command->name);
        $this->assertEquals('Juicy grilled chicken breast', $command->description);
        $this->assertEquals(1299, $command->basePriceCents);
        $this->assertEquals('USD', $command->currency);
        $this->assertEquals(['gluten', 'dairy'], $command->allergens);
        $this->assertEquals(['keto'], $command->dietaryPatterns);
    }

    public function test_command_uses_default_values(): void
    {
        $command = new CreateRecipeCommand(
            tenantId: '123456789',
            categoryId: '987654321',
            name: 'Grilled Chicken',
        );

        $this->assertNull($command->description);
        $this->assertEquals(0, $command->basePriceCents);
        $this->assertEquals('USD', $command->currency);
        $this->assertEquals([], $command->allergens);
        $this->assertEquals([], $command->dietaryPatterns);
    }
}
