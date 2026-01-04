<?php

declare(strict_types=1);

namespace CycleBite\Catalog\ReorderCategories;

use App\Contracts\CommandInterface;

/**
 * Command to reorder categories.
 */
final readonly class ReorderCategoriesCommand implements CommandInterface
{
    /**
     * @param array<string, int> $categoryOrder Map of category_id => sort_order
     */
    public function __construct(
        public string $tenantId,
        public array $categoryOrder,
    ) {}
}
