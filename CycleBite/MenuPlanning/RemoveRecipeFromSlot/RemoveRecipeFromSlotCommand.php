<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\RemoveRecipeFromSlot;

use App\Contracts\CommandInterface;

/**
 * Command to remove a recipe from a menu slot.
 */
final readonly class RemoveRecipeFromSlotCommand implements CommandInterface
{
    public function __construct(
        public string $cycleMenuId,
        public string $menuItemId,
    ) {}
}
