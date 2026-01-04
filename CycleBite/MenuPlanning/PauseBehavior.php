<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

/**
 * Enum representing the behavior when a menu is paused.
 */
enum PauseBehavior: string
{
    /**
     * Skip: Paused days are skipped, cycle resumes where it left off.
     */
    case Skip = 'skip';

    /**
     * Reset: After pause, cycle restarts from Day 1.
     */
    case Reset = 'reset';

    /**
     * Hold: Pause freezes position, same menu continues after unpause.
     */
    case Hold = 'hold';

    /**
     * Get the label for display.
     */
    public function label(): string
    {
        return match ($this) {
            self::Skip => 'Skip',
            self::Reset => 'Reset',
            self::Hold => 'Hold',
        };
    }

    /**
     * Get a description of the behavior.
     */
    public function description(): string
    {
        return match ($this) {
            self::Skip => 'Paused days are skipped, cycle resumes where it left off',
            self::Reset => 'After pause, cycle restarts from Day 1',
            self::Hold => 'Pause freezes position, same menu continues after unpause',
        };
    }
}
