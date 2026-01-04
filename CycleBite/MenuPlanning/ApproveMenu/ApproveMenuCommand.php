<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\ApproveMenu;

use App\Contracts\CommandInterface;

/**
 * Command to approve a menu.
 */
final readonly class ApproveMenuCommand implements CommandInterface
{
    public function __construct(
        public string $cycleMenuId,
        public string $approvedBy,
    ) {}
}
