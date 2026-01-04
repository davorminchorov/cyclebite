<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\ArchiveMenu;

use App\Contracts\CommandInterface;

/**
 * Command to archive a menu.
 */
final readonly class ArchiveMenuCommand implements CommandInterface
{
    public function __construct(
        public string $cycleMenuId,
        public string $archivedBy,
    ) {}
}
