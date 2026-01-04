<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\ResumeMenu;

use App\Contracts\CommandInterface;

/**
 * Command to resume a paused menu.
 */
final readonly class ResumeMenuCommand implements CommandInterface
{
    public function __construct(
        public string $cycleMenuId,
        public string $resumedBy,
    ) {}
}
