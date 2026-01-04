<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\CreateCustomer;

use App\Models\User;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests for customer creation.
 */
class CreateCustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_creation_requires_authentication(): void
    {
        $response = $this->postJson('/api/v1/customers', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        $response->assertUnauthorized();
    }

    public function test_customer_creation_requires_name(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/customers', [
                'email' => 'john@example.com',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_customer_creation_requires_email(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/customers', [
                'name' => 'John Doe',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_customer_email_must_be_valid(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/customers', [
                'name' => 'John Doe',
                'email' => 'invalid-email',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_customer_tags_must_be_array(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/customers', [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'tags' => 'not-an-array',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['tags']);
    }

    public function test_customer_phone_cannot_exceed_max_length(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/customers', [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => str_repeat('1', 51),
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['phone']);
    }

    public function test_command_can_be_constructed(): void
    {
        $command = new CreateCustomerCommand(
            tenantId: '123456789',
            name: 'John Doe',
            email: 'john@example.com',
            phone: '+1234567890',
            address: '123 Main St',
            notes: 'Test notes',
            tags: ['vip', 'priority'],
        );

        $this->assertEquals('123456789', $command->tenantId);
        $this->assertEquals('John Doe', $command->name);
        $this->assertEquals('john@example.com', $command->email);
        $this->assertEquals('+1234567890', $command->phone);
        $this->assertEquals('123 Main St', $command->address);
        $this->assertEquals('Test notes', $command->notes);
        $this->assertEquals(['vip', 'priority'], $command->tags);
    }

    public function test_command_uses_default_values(): void
    {
        $command = new CreateCustomerCommand(
            tenantId: '123456789',
            name: 'John Doe',
            email: 'john@example.com',
        );

        $this->assertNull($command->phone);
        $this->assertNull($command->address);
        $this->assertNull($command->notes);
        $this->assertEquals([], $command->tags);
    }
}
