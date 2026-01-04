<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\CreateCycleMenu;

use App\Models\User;
use CycleBite\MenuPlanning\PauseBehavior;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests for cycle menu creation.
 */
class CreateCycleMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_cycle_menu_creation_requires_authentication(): void
    {
        $response = $this->postJson('/api/v1/cycle-menus', [
            'name' => 'Weekly Lunch Menu',
        ]);

        $response->assertUnauthorized();
    }

    public function test_cycle_menu_creation_requires_name(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/cycle-menus', []);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_cycle_menu_name_cannot_be_empty(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/cycle-menus', [
                'name' => '',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_cycle_length_must_be_positive(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/cycle-menus', [
                'name' => 'Test Menu',
                'cycle_length_days' => 0,
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['cycle_length_days']);
    }

    public function test_cycle_length_cannot_exceed_42_days(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/cycle-menus', [
                'name' => 'Test Menu',
                'cycle_length_days' => 50,
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['cycle_length_days']);
    }

    public function test_pause_behavior_must_be_valid(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->forTenant($tenant)->admin()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/cycle-menus', [
                'name' => 'Test Menu',
                'pause_behavior' => 'invalid',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['pause_behavior']);
    }

    public function test_command_can_be_constructed(): void
    {
        $command = new CreateCycleMenuCommand(
            tenantId: '123456789',
            name: 'Weekly Lunch Menu',
            createdBy: '987654321',
            description: 'A delicious weekly lunch menu',
            cycleLengthDays: 7,
            pauseBehavior: 'skip',
        );

        $this->assertEquals('123456789', $command->tenantId);
        $this->assertEquals('Weekly Lunch Menu', $command->name);
        $this->assertEquals('987654321', $command->createdBy);
        $this->assertEquals('A delicious weekly lunch menu', $command->description);
        $this->assertEquals(7, $command->cycleLengthDays);
        $this->assertEquals('skip', $command->pauseBehavior);
    }

    public function test_command_uses_default_values(): void
    {
        $command = new CreateCycleMenuCommand(
            tenantId: '123456789',
            name: 'Weekly Lunch Menu',
            createdBy: '987654321',
        );

        $this->assertNull($command->description);
        $this->assertEquals(7, $command->cycleLengthDays);
        $this->assertEquals('skip', $command->pauseBehavior);
    }

    public function test_all_pause_behavior_enum_values_exist(): void
    {
        // Verify all expected pause behaviors are defined
        $expectedBehaviors = ['skip', 'reset', 'hold'];
        $actualBehaviors = array_map(fn ($case) => $case->value, PauseBehavior::cases());

        $this->assertEquals($expectedBehaviors, $actualBehaviors);
    }
}
