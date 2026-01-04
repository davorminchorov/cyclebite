<?php

declare(strict_types=1);

namespace CycleBite\Catalog\DeleteCategory;

use App\Contracts\CommandInterface;

/**
 * Command to soft delete a category.
 */
final readonly class DeleteCategoryCommand implements CommandInterface
{
    public function __construct(
        public string $categoryId,
    ) {}
}
