<?php

declare(strict_types=1);

namespace CycleBite\Onboarding\GetOnboardingProgress;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * JSON:API resource for OnboardingProgress.
 *
 * @mixin OnboardingProgress
 */
final class OnboardingProgressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => 'onboarding-progress',
            'id' => $this->tenantId,
            'attributes' => [
                'current_step' => $this->currentStep->value,
                'current_step_number' => $this->currentStep->stepNumber(),
                'current_step_label' => $this->currentStep->label(),
                'steps' => array_values($this->steps),
                'completed_steps' => $this->completedSteps,
                'total_steps' => $this->totalSteps,
                'completion_percentage' => $this->completionPercentage,
                'is_complete' => $this->isComplete,
                'completed_at' => $this->completedAt?->toIso8601String(),
                'can_complete' => $this->canComplete(),
                'next_action' => $this->getNextAction(),
            ],
        ];
    }
}
