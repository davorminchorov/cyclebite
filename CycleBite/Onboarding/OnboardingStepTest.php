<?php

declare(strict_types=1);

namespace CycleBite\Onboarding;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Unit tests for the OnboardingStep enum.
 */
class OnboardingStepTest extends TestCase
{
    #[Test]
    public function all_steps_returns_six_steps(): void
    {
        $steps = OnboardingStep::allSteps();

        $this->assertCount(6, $steps);
        $this->assertContains(OnboardingStep::BasicInfo, $steps);
        $this->assertContains(OnboardingStep::MealPeriods, $steps);
        $this->assertContains(OnboardingStep::FirstCategory, $steps);
        $this->assertContains(OnboardingStep::FirstRecipe, $steps);
        $this->assertContains(OnboardingStep::FirstCycleMenu, $steps);
        $this->assertContains(OnboardingStep::InviteTeam, $steps);
    }

    #[Test]
    public function total_steps_returns_six(): void
    {
        $this->assertEquals(6, OnboardingStep::totalSteps());
    }

    #[Test]
    public function step_numbers_are_sequential(): void
    {
        $this->assertEquals(1, OnboardingStep::BasicInfo->stepNumber());
        $this->assertEquals(2, OnboardingStep::MealPeriods->stepNumber());
        $this->assertEquals(3, OnboardingStep::FirstCategory->stepNumber());
        $this->assertEquals(4, OnboardingStep::FirstRecipe->stepNumber());
        $this->assertEquals(5, OnboardingStep::FirstCycleMenu->stepNumber());
        $this->assertEquals(6, OnboardingStep::InviteTeam->stepNumber());
        $this->assertEquals(7, OnboardingStep::Complete->stepNumber());
    }

    #[Test]
    public function invite_team_is_optional(): void
    {
        $this->assertFalse(OnboardingStep::InviteTeam->isRequired());
    }

    #[Test]
    public function all_other_steps_are_required(): void
    {
        $this->assertTrue(OnboardingStep::BasicInfo->isRequired());
        $this->assertTrue(OnboardingStep::MealPeriods->isRequired());
        $this->assertTrue(OnboardingStep::FirstCategory->isRequired());
        $this->assertTrue(OnboardingStep::FirstRecipe->isRequired());
        $this->assertTrue(OnboardingStep::FirstCycleMenu->isRequired());
    }

    #[Test]
    public function next_step_returns_correct_sequence(): void
    {
        $this->assertEquals(OnboardingStep::MealPeriods, OnboardingStep::BasicInfo->nextStep());
        $this->assertEquals(OnboardingStep::FirstCategory, OnboardingStep::MealPeriods->nextStep());
        $this->assertEquals(OnboardingStep::FirstRecipe, OnboardingStep::FirstCategory->nextStep());
        $this->assertEquals(OnboardingStep::FirstCycleMenu, OnboardingStep::FirstRecipe->nextStep());
        $this->assertEquals(OnboardingStep::InviteTeam, OnboardingStep::FirstCycleMenu->nextStep());
        $this->assertEquals(OnboardingStep::Complete, OnboardingStep::InviteTeam->nextStep());
        $this->assertNull(OnboardingStep::Complete->nextStep());
    }

    #[Test]
    public function previous_step_returns_correct_sequence(): void
    {
        $this->assertNull(OnboardingStep::BasicInfo->previousStep());
        $this->assertEquals(OnboardingStep::BasicInfo, OnboardingStep::MealPeriods->previousStep());
        $this->assertEquals(OnboardingStep::MealPeriods, OnboardingStep::FirstCategory->previousStep());
        $this->assertEquals(OnboardingStep::FirstCategory, OnboardingStep::FirstRecipe->previousStep());
        $this->assertEquals(OnboardingStep::FirstRecipe, OnboardingStep::FirstCycleMenu->previousStep());
        $this->assertEquals(OnboardingStep::FirstCycleMenu, OnboardingStep::InviteTeam->previousStep());
        $this->assertEquals(OnboardingStep::InviteTeam, OnboardingStep::Complete->previousStep());
    }

    #[Test]
    public function all_steps_have_labels(): void
    {
        foreach (OnboardingStep::allSteps() as $step) {
            $this->assertNotEmpty($step->label());
        }

        $this->assertEquals('Basic Information', OnboardingStep::BasicInfo->label());
        $this->assertEquals('Configure Meal Periods', OnboardingStep::MealPeriods->label());
    }
}
