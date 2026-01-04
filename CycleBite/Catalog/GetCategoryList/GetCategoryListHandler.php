<?php

declare(strict_types=1);

namespace CycleBite\Catalog\GetCategoryList;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Catalog\Category;
use Illuminate\Database\Eloquent\Collection;

/**
 * Handler for GetCategoryListQuery.
 */
final readonly class GetCategoryListHandler implements QueryHandlerInterface
{
    /**
     * @param GetCategoryListQuery $query
     * @return Collection<int, Category>
     */
    public function handle(QueryInterface $query): Collection
    {
        return Category::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->ordered()
            ->get();
    }
}
