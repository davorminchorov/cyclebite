<?php

declare(strict_types=1);

namespace CycleBite\Tenant\GetTenantSettings;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Tenant\Tenant;

/**
 * Handler for GetTenantSettingsQuery.
 */
final readonly class GetTenantSettingsHandler implements QueryHandlerInterface
{
    /**
     * @param GetTenantSettingsQuery $query
     */
    public function handle(QueryInterface $query): ?Tenant
    {
        return Tenant::find($query->tenantId);
    }
}
