<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetCustomerOrderHistory;

use App\Contracts\QueryInterface;

/**
 * Query to get a customer's order history.
 */
final readonly class GetCustomerOrderHistoryQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
        public string $customerId,
        public int $page = 1,
        public int $perPage = 20,
    ) {}
}
