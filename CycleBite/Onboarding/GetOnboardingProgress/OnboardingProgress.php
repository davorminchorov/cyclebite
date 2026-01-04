<?php

declare(strict_types=1);

namespace CycleBite\Onboarding\GetOnboardingProgress;

use Carbon\CarbonInterface;
use CycleBite\Onboarding\OnboardingStep;

/**
 * Data transfer object representing onboarding progress.
 */
final readonly class OnboardingProgress
{
    /**
     * @param array<string, array{step: string, label: string, step_number: int, is_required: bool, is_completed: bool}> $steps
     */
    public function __construct(
        public string $tenantId,
        public OnboardingStep $currentStep,
        public array $steps,
        public int $completedSteps,
        public int $totalSteps,
        public int $completionPercentage,
        public bool $isComplete,
        public ?CarbonInterface $completedAt,
    ) {}

    /**
     * Check if the tenant can complete onboarding.
     *
     * All required steps must be completed.
     */
    public function canComplete(): bool
    {
        if ($this->isComplete) {
            return false;
        }

        foreach (OnboardingStep::allSteps() as $step) {
            if ($step->isRequired() && ! $this->steps[$step->value]['is_completed']) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get the next action the user should take.
     */
    public function getNextAction(): ?string
    {
        if ($this->isComplete) {
            return null;
        }

        return match ($this->currentStep) {
            OnboardingStep::BasicInfo => 'Complete your organization details',
            OnboardingStep::MealPeriods => 'Configure your meal periods (e.g., Breakfast, Lunch, Dinner)',
            OnboardingStep::FirstCategory => 'Create your first recipe category',
            OnboardingStep::FirstRecipe => 'Create your first recipe',
            OnboardingStep::FirstCycleMenu => 'Create your first cycle menu',
            OnboardingStep::InviteTeam => 'Invite team members (optional)',
            OnboardingStep::Complete => null,
        };
    }
}
