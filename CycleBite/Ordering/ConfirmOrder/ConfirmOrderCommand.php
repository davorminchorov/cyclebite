<?php

declare(strict_types=1);

namespace CycleBite\Ordering\ConfirmOrder;

use App\Contracts\CommandInterface;

/**
 * Command to confirm an order.
 */
final readonly class ConfirmOrderCommand implements CommandInterface
{
    public function __construct(
        public string $orderId,
        public string $confirmedBy,
    ) {}
}
