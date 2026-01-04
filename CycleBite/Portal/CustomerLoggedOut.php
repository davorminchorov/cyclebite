<?php

declare(strict_types=1);

namespace CycleBite\Portal;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event raised when a customer logs out of the portal.
 */
final readonly class CustomerLoggedOut extends DomainEvent
{
    public function __construct(
        public string $customerId,
        public string $tenantId,
    ) {}
}
