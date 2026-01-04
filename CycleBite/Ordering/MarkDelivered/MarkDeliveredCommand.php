<?php

declare(strict_types=1);

namespace CycleBite\Ordering\MarkDelivered;

use App\Contracts\CommandInterface;

/**
 * Command to mark order as delivered.
 */
final readonly class MarkDeliveredCommand implements CommandInterface
{
    public function __construct(
        public string $orderId,
        public string $deliveredBy,
    ) {}
}
