<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetActiveOrders;

use App\Contracts\QueryInterface;
use CycleBite\Ordering\OrderStatus;

/**
 * Query to get active (in-progress) orders.
 */
final readonly class GetActiveOrdersQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
        public ?string $date = null,
        public ?OrderStatus $status = null,
        public int $page = 1,
        public int $perPage = 20,
    ) {}
}
