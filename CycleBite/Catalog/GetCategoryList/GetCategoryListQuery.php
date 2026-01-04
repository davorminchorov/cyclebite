<?php

declare(strict_types=1);

namespace CycleBite\Catalog\GetCategoryList;

use App\Contracts\QueryInterface;

/**
 * Query to get the list of categories.
 */
final readonly class GetCategoryListQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
    ) {}
}
