<?php

declare(strict_types=1);

namespace CycleBite\Tenant\RegisterTenant;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests for tenant registration validation.
 *
 * Note: Full integration tests with event sourcing will be added
 * once the EventSauce infrastructure is properly configured for testing.
 */
class RegisterTenantTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_requires_tenant_name(): void
    {
        $response = $this->postJson('/api/v1/tenants', [
            'timezone' => 'UTC',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_registration_validates_timezone(): void
    {
        $response = $this->postJson('/api/v1/tenants', [
            'name' => 'Test Corp',
            'timezone' => 'Invalid/Timezone',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['timezone']);
    }

    public function test_registration_validates_locale(): void
    {
        $response = $this->postJson('/api/v1/tenants', [
            'name' => 'Test Corp',
            'locale' => 'invalid',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['locale']);
    }

    public function test_name_must_be_at_least_two_characters(): void
    {
        $response = $this->postJson('/api/v1/tenants', [
            'name' => 'A',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_command_can_be_constructed(): void
    {
        $command = new RegisterTenantCommand(
            name: 'Test Company',
            timezone: 'America/New_York',
            locale: 'en',
        );

        $this->assertEquals('Test Company', $command->name);
        $this->assertEquals('America/New_York', $command->timezone);
        $this->assertEquals('en', $command->locale);
    }

    public function test_command_uses_default_values(): void
    {
        $command = new RegisterTenantCommand(name: 'Test Company');

        $this->assertEquals('UTC', $command->timezone);
        $this->assertEquals('en', $command->locale);
    }
}
