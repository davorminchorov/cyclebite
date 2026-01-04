<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalProfile;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\CustomerManagement\Customer;

/**
 * Handler for GetPortalProfileQuery.
 */
final readonly class GetPortalProfileHandler implements QueryHandlerInterface
{
    /**
     * @param GetPortalProfileQuery $query
     */
    public function handle(QueryInterface $query): ?Customer
    {
        return Customer::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->where('id', $query->customerId)
            ->first();
    }
}
