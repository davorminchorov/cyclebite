<?php

declare(strict_types=1);

namespace CycleBite\Ordering\CompleteOrder;

use App\Contracts\CommandInterface;

/**
 * Command to complete an order.
 */
final readonly class CompleteOrderCommand implements CommandInterface
{
    public function __construct(
        public string $orderId,
        public string $completedBy,
    ) {}
}
