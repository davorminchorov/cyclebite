<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerDirectory;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\CustomerManagement\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Handler for GetCustomerDirectoryQuery.
 */
final readonly class GetCustomerDirectoryHandler implements QueryHandlerInterface
{
    /**
     * @param  GetCustomerDirectoryQuery  $query
     * @return LengthAwarePaginator<Customer>
     */
    public function handle(QueryInterface $query): LengthAwarePaginator
    {
        $builder = Customer::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId);

        // Apply search filter
        if ($query->search !== null && $query->search !== '') {
            $search = $query->search;
            $builder->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Apply tag filters (must have ALL specified tags)
        if ($query->tags !== null && count($query->tags) > 0) {
            foreach ($query->tags as $tag) {
                $builder->whereJsonContains('tags', strtolower(trim($tag)));
            }
        }

        return $builder
            ->orderBy('name')
            ->paginate(perPage: $query->perPage, page: $query->page);
    }
}
