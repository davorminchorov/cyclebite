<?php

declare(strict_types=1);

namespace CycleBite\Ordering\MarkReady;

use App\Contracts\CommandInterface;

/**
 * Command to mark order as ready.
 */
final readonly class MarkReadyCommand implements CommandInterface
{
    public function __construct(
        public string $orderId,
        public string $readyBy,
    ) {}
}
