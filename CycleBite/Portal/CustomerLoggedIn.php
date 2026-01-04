<?php

declare(strict_types=1);

namespace CycleBite\Portal;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event raised when a customer logs in to the portal.
 */
final readonly class CustomerLoggedIn extends DomainEvent
{
    public function __construct(
        public string $customerId,
        public string $tenantId,
        public string $email,
        public string $ipAddress,
        public string $userAgent,
    ) {}
}
