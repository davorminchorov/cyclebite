<?php

declare(strict_types=1);

namespace CycleBite\Ordering\CancelOrder;

use App\Contracts\CommandInterface;

/**
 * Command to cancel an order.
 */
final readonly class CancelOrderCommand implements CommandInterface
{
    public function __construct(
        public string $orderId,
        public string $cancelledBy,
        public ?string $reason = null,
    ) {}
}
