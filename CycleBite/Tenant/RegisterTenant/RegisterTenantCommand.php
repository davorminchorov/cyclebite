<?php

declare(strict_types=1);

namespace CycleBite\Tenant\RegisterTenant;

use App\Contracts\CommandInterface;

/**
 * Command to register a new tenant.
 */
final readonly class RegisterTenantCommand implements CommandInterface
{
    public function __construct(
        public string $name,
        public string $timezone = 'UTC',
        public string $locale = 'en',
    ) {}
}
