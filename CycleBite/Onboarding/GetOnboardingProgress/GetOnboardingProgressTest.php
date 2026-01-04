<?php

declare(strict_types=1);

namespace CycleBite\Onboarding\GetOnboardingProgress;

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
 * Tests for the GetOnboardingProgress query.
 */
class GetOnboardingProgressTest extends TestCase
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
        $response = $this->getJson('/api/v1/onboarding/progress');

        $response->assertUnauthorized();
    }

    #[Test]
    public function returns_progress_for_new_tenant(): void
    {
        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/onboarding/progress');

        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                'type',
                'id',
                'attributes' => [
                    'current_step',
                    'current_step_number',
                    'current_step_label',
                    'steps',
                    'completed_steps',
                    'total_steps',
                    'completion_percentage',
                    'is_complete',
                    'completed_at',
                    'can_complete',
                    'next_action',
                ],
            ],
        ]);

        $response->assertJson([
            'data' => [
                'type' => 'onboarding-progress',
                'attributes' => [
                    'is_complete' => false,
                    'total_steps' => 6,
                ],
            ],
        ]);
    }

    #[Test]
    public function basic_info_is_always_completed(): void
    {
        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/onboarding/progress');

        $response->assertOk();

        $steps = collect($response->json('data.attributes.steps'));
        $basicInfoStep = $steps->firstWhere('step', 'basic_info');

        $this->assertTrue($basicInfoStep['is_completed']);
    }

    #[Test]
    public function meal_periods_step_incomplete_when_none_exist(): void
    {
        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/onboarding/progress');

        $response->assertOk();

        $steps = collect($response->json('data.attributes.steps'));
        $mealPeriodsStep = $steps->firstWhere('step', 'meal_periods');

        $this->assertFalse($mealPeriodsStep['is_completed']);
    }

    #[Test]
    public function meal_periods_step_complete_when_periods_exist(): void
    {
        MealPeriod::factory()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Breakfast',
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/onboarding/progress');

        $response->assertOk();

        $steps = collect($response->json('data.attributes.steps'));
        $mealPeriodsStep = $steps->firstWhere('step', 'meal_periods');

        $this->assertTrue($mealPeriodsStep['is_completed']);
    }

    #[Test]
    public function category_step_complete_when_category_exists(): void
    {
        Category::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/onboarding/progress');

        $response->assertOk();

        $steps = collect($response->json('data.attributes.steps'));
        $categoryStep = $steps->firstWhere('step', 'first_category');

        $this->assertTrue($categoryStep['is_completed']);
    }

    #[Test]
    public function recipe_step_complete_when_recipe_exists(): void
    {
        $category = Category::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);

        Recipe::factory()->create([
            'tenant_id' => $this->tenant->id,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/onboarding/progress');

        $response->assertOk();

        $steps = collect($response->json('data.attributes.steps'));
        $recipeStep = $steps->firstWhere('step', 'first_recipe');

        $this->assertTrue($recipeStep['is_completed']);
    }

    #[Test]
    public function cycle_menu_step_complete_when_menu_exists(): void
    {
        CycleMenu::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/onboarding/progress');

        $response->assertOk();

        $steps = collect($response->json('data.attributes.steps'));
        $menuStep = $steps->firstWhere('step', 'first_cycle_menu');

        $this->assertTrue($menuStep['is_completed']);
    }

    #[Test]
    public function completion_percentage_reflects_required_steps(): void
    {
        // Create required items for 4 of 5 required steps (basic info is auto-complete)
        MealPeriod::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);

        $category = Category::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);

        Recipe::factory()->create([
            'tenant_id' => $this->tenant->id,
            'category_id' => $category->id,
        ]);

        // 4 required steps done: basic_info, meal_periods, first_category, first_recipe
        // 1 required step remaining: first_cycle_menu
        // 5 total required steps = 80% complete

        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/onboarding/progress');

        $response->assertOk();
        $response->assertJson([
            'data' => [
                'attributes' => [
                    'completed_steps' => 4,
                    'completion_percentage' => 80,
                ],
            ],
        ]);
    }

    #[Test]
    public function can_complete_returns_true_when_all_required_steps_done(): void
    {
        // Complete all required steps
        MealPeriod::factory()->create(['tenant_id' => $this->tenant->id]);

        $category = Category::factory()->create(['tenant_id' => $this->tenant->id]);

        Recipe::factory()->create([
            'tenant_id' => $this->tenant->id,
            'category_id' => $category->id,
        ]);

        CycleMenu::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/onboarding/progress');

        $response->assertOk();
        $response->assertJson([
            'data' => [
                'attributes' => [
                    'can_complete' => true,
                ],
            ],
        ]);
    }

    #[Test]
    public function can_complete_returns_false_when_required_steps_missing(): void
    {
        // Only create meal periods, skip other required steps
        MealPeriod::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/onboarding/progress');

        $response->assertOk();
        $response->assertJson([
            'data' => [
                'attributes' => [
                    'can_complete' => false,
                ],
            ],
        ]);
    }

    #[Test]
    public function is_complete_true_when_onboarding_completed_at_set(): void
    {
        $this->tenant->update([
            'onboarding_completed_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/onboarding/progress');

        $response->assertOk();
        $response->assertJson([
            'data' => [
                'attributes' => [
                    'is_complete' => true,
                ],
            ],
        ]);
    }
}
