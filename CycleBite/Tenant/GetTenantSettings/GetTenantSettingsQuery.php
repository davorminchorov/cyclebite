<?php

declare(strict_types=1);

namespace CycleBite\Tenant\GetTenantSettings;

use App\Contracts\QueryInterface;

/**
 * Query to get tenant settings.
 */
final readonly class GetTenantSettingsQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
    ) {}
}
