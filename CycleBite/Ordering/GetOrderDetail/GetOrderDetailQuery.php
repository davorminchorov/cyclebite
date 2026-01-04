<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetOrderDetail;

use App\Contracts\QueryInterface;

/**
 * Query to get order details.
 */
final readonly class GetOrderDetailQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
        public string $orderId,
    ) {}
}
