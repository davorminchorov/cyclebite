<?php

declare(strict_types=1);

namespace CycleBite\Onboarding\GetOnboardingProgress;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use App\Support\Result\Result;
use CycleBite\Catalog\Category;
use CycleBite\Catalog\Recipe;
use CycleBite\MenuPlanning\CycleMenu;
use CycleBite\MenuPlanning\MealPeriod;
use CycleBite\Onboarding\OnboardingStep;
use CycleBite\Tenant\Tenant;
use Illuminate\Support\Facades\DB;

/**
 * Handler for GetOnboardingProgressQuery.
 *
 * Computes the current onboarding state by checking what data exists for the tenant.
 */
final readonly class GetOnboardingProgressHandler implements QueryHandlerInterface
{
    /**
     * @param GetOnboardingProgressQuery $query
     * @return Result<OnboardingProgress>
     */
    public function handle(QueryInterface $query): Result
    {
        $tenant = Tenant::query()->find($query->tenantId);

        if ($tenant === null) {
            return Result::failure('Tenant not found.', 'TENANT_NOT_FOUND');
        }

        // Check each step's completion status
        $hasMealPeriods = MealPeriod::query()
            ->where('tenant_id', $query->tenantId)
            ->exists();

        $hasCategories = Category::query()
            ->where('tenant_id', $query->tenantId)
            ->exists();

        $hasRecipes = Recipe::query()
            ->where('tenant_id', $query->tenantId)
            ->exists();

        $hasCycleMenus = CycleMenu::query()
            ->where('tenant_id', $query->tenantId)
            ->exists();

        $hasInvitedUsers = DB::table('users')
            ->where('tenant_id', $query->tenantId)
            ->where('status', 'pending') // Pending invitations
            ->orWhere(function ($q) use ($query): void {
                $q->where('tenant_id', $query->tenantId)
                    ->whereNotNull('invited_by'); // Users who were invited
            })
            ->exists();

        $isComplete = $tenant->onboarding_completed_at !== null;

        // Build step status array
        $steps = [];
        foreach (OnboardingStep::allSteps() as $step) {
            $isStepCompleted = match ($step) {
                OnboardingStep::BasicInfo => true, // Always completed after registration
                OnboardingStep::MealPeriods => $hasMealPeriods,
                OnboardingStep::FirstCategory => $hasCategories,
                OnboardingStep::FirstRecipe => $hasRecipes,
                OnboardingStep::FirstCycleMenu => $hasCycleMenus,
                OnboardingStep::InviteTeam => $hasInvitedUsers || $isComplete, // Optional, so marked complete if onboarding is done
            };

            $steps[$step->value] = [
                'step' => $step->value,
                'label' => $step->label(),
                'step_number' => $step->stepNumber(),
                'is_required' => $step->isRequired(),
                'is_completed' => $isStepCompleted,
            ];
        }

        // Determine current step (first incomplete required step)
        $currentStep = OnboardingStep::BasicInfo;
        foreach (OnboardingStep::allSteps() as $step) {
            if (! $steps[$step->value]['is_completed'] && $step->isRequired()) {
                $currentStep = $step;
                break;
            }
            if ($step === OnboardingStep::InviteTeam && ! $isComplete) {
                // If we're at invite team and not complete, this is current
                $currentStep = $step;
            }
        }

        // Calculate completion percentage
        $completedRequiredSteps = 0;
        $totalRequiredSteps = 0;
        foreach (OnboardingStep::allSteps() as $step) {
            if ($step->isRequired()) {
                $totalRequiredSteps++;
                if ($steps[$step->value]['is_completed']) {
                    $completedRequiredSteps++;
                }
            }
        }
        $completionPercentage = $totalRequiredSteps > 0
            ? (int) round(($completedRequiredSteps / $totalRequiredSteps) * 100)
            : 0;

        $progress = new OnboardingProgress(
            tenantId: $query->tenantId,
            currentStep: $currentStep,
            steps: $steps,
            completedSteps: $completedRequiredSteps,
            totalSteps: OnboardingStep::totalSteps(),
            completionPercentage: $completionPercentage,
            isComplete: $isComplete,
            completedAt: $tenant->onboarding_completed_at,
        );

        return Result::success($progress);
    }
}
