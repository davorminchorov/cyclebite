<?php

declare(strict_types=1);

namespace CycleBite\Catalog\UpdateCategory;

use App\Contracts\CommandInterface;

/**
 * Command to update an existing category.
 */
final readonly class UpdateCategoryCommand implements CommandInterface
{
    public function __construct(
        public string $categoryId,
        public ?string $name = null,
        public ?string $description = null,
    ) {}
}
