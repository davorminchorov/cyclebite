<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\CreateCycleMenu;

use App\Contracts\CommandInterface;

/**
 * Command to create a new cycle menu.
 */
final readonly class CreateCycleMenuCommand implements CommandInterface
{
    public function __construct(
        public string $tenantId,
        public string $name,
        public string $createdBy,
        public ?string $description = null,
        public int $cycleLengthDays = 7,
        public string $pauseBehavior = 'skip',
    ) {}
}
