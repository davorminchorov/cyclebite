<?php

declare(strict_types=1);

namespace CycleBite\Onboarding\CompleteOnboarding;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Bus\QueryBus;
use App\Support\Result\Result;
use Carbon\CarbonImmutable;
use CycleBite\Onboarding\GetOnboardingProgress\GetOnboardingProgressQuery;
use CycleBite\Tenant\Tenant;

/**
 * Handler for CompleteOnboardingCommand.
 *
 * For now, this directly updates the read model.
 * Event sourcing can be added later when the repository bindings are configured.
 */
final readonly class CompleteOnboardingHandler implements CommandHandlerInterface
{
    public function __construct(
        private QueryBus $queryBus,
    ) {}

    /**
     * @param CompleteOnboardingCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        // First, check if onboarding can be completed (all required steps done)
        $progressResult = $this->queryBus->ask(
            new GetOnboardingProgressQuery($command->tenantId)
        );

        if (! $progressResult->isSuccess()) {
            return $progressResult;
        }

        $progress = $progressResult->getValue();

        // Check if already complete first (before canComplete check)
        if ($progress->isComplete) {
            return Result::failure(
                'Onboarding has already been completed.',
                'ONBOARDING_ALREADY_COMPLETE'
            );
        }

        if (! $progress->canComplete()) {
            $nextAction = $progress->getNextAction() ?? 'Complete all required steps';

            return Result::failure(
                "Cannot complete onboarding. {$nextAction}",
                'ONBOARDING_INCOMPLETE'
            );
        }

        // Update the read model directly
        $tenant = Tenant::query()->find($command->tenantId);

        if ($tenant === null) {
            return Result::failure('Tenant not found.', 'TENANT_NOT_FOUND');
        }

        $completedAt = CarbonImmutable::now();

        $tenant->update([
            'onboarding_completed_at' => $completedAt,
        ]);

        return Result::success([
            'tenant_id' => $command->tenantId,
            'completed_by' => $command->completedBy,
            'completed_at' => $completedAt->toIso8601String(),
        ]);
    }
}
