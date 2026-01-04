<?php

declare(strict_types=1);

namespace CycleBite\Tenant\ArchiveTenant;

use App\Contracts\CommandInterface;

/**
 * Command to archive (soft delete) a tenant.
 */
final readonly class ArchiveTenantCommand implements CommandInterface
{
    public function __construct(
        public string $tenantId,
        public ?string $reason = null,
    ) {}
}
