<?php

declare(strict_types=1);

namespace CycleBite\Onboarding;

/**
 * Enum representing the steps in the onboarding wizard.
 *
 * The onboarding flow guides new tenants through initial setup:
 * 1. Basic tenant info (handled during registration)
 * 2. Configure meal periods
 * 3. Create first category
 * 4. Create first recipe
 * 5. Create first cycle menu
 * 6. Invite team members (optional)
 */
enum OnboardingStep: string
{
    case BasicInfo = 'basic_info';
    case MealPeriods = 'meal_periods';
    case FirstCategory = 'first_category';
    case FirstRecipe = 'first_recipe';
    case FirstCycleMenu = 'first_cycle_menu';
    case InviteTeam = 'invite_team';
    case Complete = 'complete';

    /**
     * Get the step number (1-based).
     */
    public function stepNumber(): int
    {
        return match ($this) {
            self::BasicInfo => 1,
            self::MealPeriods => 2,
            self::FirstCategory => 3,
            self::FirstRecipe => 4,
            self::FirstCycleMenu => 5,
            self::InviteTeam => 6,
            self::Complete => 7,
        };
    }

    /**
     * Get the human-readable label for this step.
     */
    public function label(): string
    {
        return match ($this) {
            self::BasicInfo => 'Basic Information',
            self::MealPeriods => 'Configure Meal Periods',
            self::FirstCategory => 'Create First Category',
            self::FirstRecipe => 'Create First Recipe',
            self::FirstCycleMenu => 'Create First Cycle Menu',
            self::InviteTeam => 'Invite Team Members',
            self::Complete => 'Complete',
        };
    }

    /**
     * Check if this step is required (cannot be skipped).
     */
    public function isRequired(): bool
    {
        return match ($this) {
            self::InviteTeam => false, // Team invite is optional
            default => true,
        };
    }

    /**
     * Get the next step in the sequence.
     */
    public function nextStep(): ?self
    {
        return match ($this) {
            self::BasicInfo => self::MealPeriods,
            self::MealPeriods => self::FirstCategory,
            self::FirstCategory => self::FirstRecipe,
            self::FirstRecipe => self::FirstCycleMenu,
            self::FirstCycleMenu => self::InviteTeam,
            self::InviteTeam => self::Complete,
            self::Complete => null,
        };
    }

    /**
     * Get the previous step in the sequence.
     */
    public function previousStep(): ?self
    {
        return match ($this) {
            self::BasicInfo => null,
            self::MealPeriods => self::BasicInfo,
            self::FirstCategory => self::MealPeriods,
            self::FirstRecipe => self::FirstCategory,
            self::FirstCycleMenu => self::FirstRecipe,
            self::InviteTeam => self::FirstCycleMenu,
            self::Complete => self::InviteTeam,
        };
    }

    /**
     * Get all steps in order.
     *
     * @return array<self>
     */
    public static function allSteps(): array
    {
        return [
            self::BasicInfo,
            self::MealPeriods,
            self::FirstCategory,
            self::FirstRecipe,
            self::FirstCycleMenu,
            self::InviteTeam,
        ];
    }

    /**
     * Get the total number of steps (excluding Complete).
     */
    public static function totalSteps(): int
    {
        return 6;
    }
}
