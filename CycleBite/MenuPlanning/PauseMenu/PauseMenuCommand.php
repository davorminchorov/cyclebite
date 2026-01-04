<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\PauseMenu;

use App\Contracts\CommandInterface;

/**
 * Command to pause a menu.
 */
final readonly class PauseMenuCommand implements CommandInterface
{
    public function __construct(
        public string $cycleMenuId,
        public string $pausedBy,
        public ?string $reason = null,
    ) {}
}
