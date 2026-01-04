<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerMenuView;

use App\Contracts\QueryInterface;

/**
 * Query to get a customer's menu view with dietary conflict indicators.
 */
final readonly class GetCustomerMenuViewQuery implements QueryInterface
{
    public function __construct(
        public string $customerId,
        public string $tenantId,
    ) {}
}
