<?php

declare(strict_types=1);

namespace CycleBite\Ordering\ApproveModification;

use App\Contracts\CommandInterface;

/**
 * Command to approve an order modification request.
 */
final readonly class ApproveModificationCommand implements CommandInterface
{
    public function __construct(
        public string $orderId,
        public string $approvedBy,
    ) {}
}
