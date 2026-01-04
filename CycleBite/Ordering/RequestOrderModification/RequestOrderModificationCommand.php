<?php

declare(strict_types=1);

namespace CycleBite\Ordering\RequestOrderModification;

use App\Contracts\CommandInterface;

/**
 * Command to request an order modification.
 */
final readonly class RequestOrderModificationCommand implements CommandInterface
{
    public function __construct(
        public string $orderId,
        public string $requestedBy,
        public string $changeRequest,
    ) {}
}
