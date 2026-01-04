<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\UpdateCycleMenu;

use App\Contracts\CommandInterface;

/**
 * Command to update a cycle menu.
 */
final readonly class UpdateCycleMenuCommand implements CommandInterface
{
    public function __construct(
        public string $cycleMenuId,
        public ?string $name = null,
        public ?string $description = null,
    ) {}
}
