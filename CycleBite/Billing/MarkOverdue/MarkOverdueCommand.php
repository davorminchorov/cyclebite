<?php

declare(strict_types=1);

namespace CycleBite\Billing\MarkOverdue;

use App\Contracts\CommandInterface;

/**
 * Command to mark an invoice as overdue.
 */
final readonly class MarkOverdueCommand implements CommandInterface
{
    public function __construct(
        public string $invoiceId,
        public string $markedBy,
    ) {}
}
