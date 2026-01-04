<?php

declare(strict_types=1);

namespace CycleBite\Ordering\RejectModification;

use App\Contracts\CommandInterface;

/**
 * Command to reject an order modification request.
 */
final readonly class RejectModificationCommand implements CommandInterface
{
    public function __construct(
        public string $orderId,
        public string $rejectedBy,
        public ?string $reason = null,
    ) {}
}
