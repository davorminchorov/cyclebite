<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\AssignRecipeToSlot;

use App\Contracts\CommandInterface;

/**
 * Command to assign a recipe to a menu slot.
 */
final readonly class AssignRecipeToSlotCommand implements CommandInterface
{
    public function __construct(
        public string $cycleMenuId,
        public string $menuDayId,
        public string $mealPeriodId,
        public string $recipeId,
        public int $sortOrder = 0,
    ) {}
}
