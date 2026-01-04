<?php

declare(strict_types=1);

namespace CycleBite\Onboarding\CompleteOnboarding;

use App\Models\User;
use CycleBite\Catalog\Category;
use CycleBite\Catalog\Recipe;
use CycleBite\MenuPlanning\CycleMenu;
use CycleBite\MenuPlanning\MealPeriod;
use CycleBite\Tenant\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Tests for the CompleteOnboarding command.
 */
class CompleteOnboardingTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::factory()->create();
        $this->user = User::factory()->create([
            'tenant_id' => $this->tenant->id,
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    #[Test]
    public function requires_authentication(): void
    {
        $response = $this->postJson('/api/v1/onboarding/complete');

        $response->assertUnauthorized();
    }

    #[Test]
    public function cannot_complete_when_required_steps_missing(): void
    {
        // No data created - missing all required steps

        $response = $this->actingAs($this->user)
            ->postJson('/api/v1/onboarding/complete');

        $response->assertUnprocessable();
    }

    #[Test]
    public function cannot_complete_without_meal_periods(): void
    {
        // Create everything except meal periods
        $category = Category::factory()->create(['tenant_id' => $this->tenant->id]);
        Recipe::factory()->create([
            'tenant_id' => $this->tenant->id,
            'category_id' => $category->id,
        ]);
        CycleMenu::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->user)
            ->postJson('/api/v1/onboarding/complete');

        $response->assertUnprocessable();
    }

    #[Test]
    public function cannot_complete_without_category(): void
    {
        MealPeriod::factory()->create(['tenant_id' => $this->tenant->id]);
        CycleMenu::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->user)
            ->postJson('/api/v1/onboarding/complete');

        $response->assertUnprocessable();
    }

    #[Test]
    public function cannot_complete_without_recipe(): void
    {
        MealPeriod::factory()->create(['tenant_id' => $this->tenant->id]);
        Category::factory()->create(['tenant_id' => $this->tenant->id]);
        CycleMenu::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->user)
            ->postJson('/api/v1/onboarding/complete');

        $response->assertUnprocessable();
    }

    #[Test]
    public function cannot_complete_without_cycle_menu(): void
    {
        MealPeriod::factory()->create(['tenant_id' => $this->tenant->id]);
        $category = Category::factory()->create(['tenant_id' => $this->tenant->id]);
        Recipe::factory()->create([
            'tenant_id' => $this->tenant->id,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($this->user)
            ->postJson('/api/v1/onboarding/complete');

        $response->assertUnprocessable();
    }

    #[Test]
    public function can_complete_when_all_required_steps_done(): void
    {
        // Create all required data
        MealPeriod::factory()->create(['tenant_id' => $this->tenant->id]);
        $category = Category::factory()->create(['tenant_id' => $this->tenant->id]);
        Recipe::factory()->create([
            'tenant_id' => $this->tenant->id,
            'category_id' => $category->id,
        ]);
        CycleMenu::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->user)
            ->postJson('/api/v1/onboarding/complete');

        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                'type',
                'id',
                'attributes' => [
                    'message',
                    'completed_by',
                ],
            ],
        ]);

        // Verify the tenant was marked as completed
        $this->tenant->refresh();
        $this->assertNotNull($this->tenant->onboarding_completed_at);
    }

    #[Test]
    public function cannot_complete_twice(): void
    {
        // Create all required data
        MealPeriod::factory()->create(['tenant_id' => $this->tenant->id]);
        $category = Category::factory()->create(['tenant_id' => $this->tenant->id]);
        Recipe::factory()->create([
            'tenant_id' => $this->tenant->id,
            'category_id' => $category->id,
        ]);
        CycleMenu::factory()->create(['tenant_id' => $this->tenant->id]);

        // Complete onboarding first time
        $this->actingAs($this->user)
            ->postJson('/api/v1/onboarding/complete')
            ->assertOk();

        // Try to complete again
        $response = $this->actingAs($this->user)
            ->postJson('/api/v1/onboarding/complete');

        $response->assertConflict();
    }

    #[Test]
    public function team_invite_is_optional_for_completion(): void
    {
        // Create all required data but don't invite any team members
        MealPeriod::factory()->create(['tenant_id' => $this->tenant->id]);
        $category = Category::factory()->create(['tenant_id' => $this->tenant->id]);
        Recipe::factory()->create([
            'tenant_id' => $this->tenant->id,
            'category_id' => $category->id,
        ]);
        CycleMenu::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->user)
            ->postJson('/api/v1/onboarding/complete');

        // Should succeed without inviting team members
        $response->assertOk();
    }
}
