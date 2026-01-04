<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\SelectCycleMenu;

use App\Contracts\CommandInterface;

/**
 * Command to select a cycle menu subscription for a customer.
 */
final readonly class SelectCycleMenuCommand implements CommandInterface
{
    public function __construct(
        public string $customerId,
        public string $cycleMenuId,
    ) {}
}
