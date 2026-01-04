<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalOrders;

use App\Contracts\QueryInterface;

/**
 * Query to get the customer's order history from the portal.
 */
final readonly class GetPortalOrdersQuery implements QueryInterface
{
    public function __construct(
        public string $customerId,
        public string $tenantId,
        public int $page = 1,
        public int $perPage = 15,
    ) {}
}
