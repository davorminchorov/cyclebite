<?php

declare(strict_types=1);

namespace CycleBite\Onboarding\CompleteOnboarding;

use App\Contracts\CommandInterface;

/**
 * Command to mark tenant onboarding as complete.
 */
final readonly class CompleteOnboardingCommand implements CommandInterface
{
    public function __construct(
        public string $tenantId,
        public string $completedBy, // User ID who completed the onboarding
    ) {}
}
