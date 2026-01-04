<?php

declare(strict_types=1);

namespace CycleBite\Onboarding\GetOnboardingProgress;

use App\Contracts\QueryInterface;

/**
 * Query to get the current onboarding progress for a tenant.
 */
final readonly class GetOnboardingProgressQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
    ) {}
}
