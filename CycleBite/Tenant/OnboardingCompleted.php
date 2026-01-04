<?php

declare(strict_types=1);

namespace CycleBite\Tenant;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event recorded when a tenant completes onboarding.
 */
final readonly class OnboardingCompleted implements DomainEvent
{
    public function __construct(
        public string $tenantId,
        public string $completedBy,
        public string $completedAt,
    ) {}
}
