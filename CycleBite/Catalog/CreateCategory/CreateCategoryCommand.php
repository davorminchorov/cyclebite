<?php

declare(strict_types=1);

namespace CycleBite\Catalog\CreateCategory;

use App\Contracts\CommandInterface;

/**
 * Command to create a new category.
 */
final readonly class CreateCategoryCommand implements CommandInterface
{
    public function __construct(
        public string $tenantId,
        public string $name,
        public ?string $description = null,
        public int $sortOrder = 0,
    ) {}
}
