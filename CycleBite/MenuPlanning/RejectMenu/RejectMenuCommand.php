<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\RejectMenu;

use App\Contracts\CommandInterface;

/**
 * Command to reject a menu.
 */
final readonly class RejectMenuCommand implements CommandInterface
{
    public function __construct(
        public string $cycleMenuId,
        public string $rejectedBy,
        public ?string $reason = null,
    ) {}
}
