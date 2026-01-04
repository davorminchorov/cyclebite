<?php

declare(strict_types=1);

namespace CycleBite\Portal;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event raised when a customer registers through the portal.
 */
final readonly class CustomerRegistered extends DomainEvent
{
    public function __construct(
        public string $customerId,
        public string $tenantId,
        public string $name,
        public string $email,
    ) {}
}
