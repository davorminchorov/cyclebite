<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerDirectory;

use App\Contracts\QueryInterface;

/**
 * Query to get the customer directory with search and tag filters.
 */
final readonly class GetCustomerDirectoryQuery implements QueryInterface
{
    /**
     * @param  array<string>|null  $tags
     */
    public function __construct(
        public string $tenantId,
        public ?string $search = null,
        public ?array $tags = null,
        public int $page = 1,
        public int $perPage = 20,
    ) {}
}
