<?php

declare(strict_types=1);

namespace CycleBite\Ordering\StartPreparation;

use App\Contracts\CommandInterface;

/**
 * Command to start order preparation.
 */
final readonly class StartPreparationCommand implements CommandInterface
{
    public function __construct(
        public string $orderId,
        public string $startedBy,
    ) {}
}
