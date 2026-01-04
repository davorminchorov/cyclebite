<?php

declare(strict_types=1);

namespace CycleBite\Tenant\ReactivateTenant;

use App\Contracts\CommandInterface;

/**
 * Command to reactivate an archived tenant.
 */
final readonly class ReactivateTenantCommand implements CommandInterface
{
    public function __construct(
        public string $tenantId,
    ) {}
}
