<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\AddMenuDay;

use App\Contracts\CommandInterface;

/**
 * Command to add a menu day to a cycle menu.
 */
final readonly class AddMenuDayCommand implements CommandInterface
{
    public function __construct(
        public string $cycleMenuId,
        public int $dayNumber,
    ) {}
}
