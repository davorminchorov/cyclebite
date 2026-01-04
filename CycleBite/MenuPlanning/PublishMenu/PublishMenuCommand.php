<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\PublishMenu;

use App\Contracts\CommandInterface;

/**
 * Command to publish a menu.
 */
final readonly class PublishMenuCommand implements CommandInterface
{
    public function __construct(
        public string $cycleMenuId,
        public string $publishedBy,
        public ?string $startDate = null,
    ) {}
}
