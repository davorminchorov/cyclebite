<?php

declare(strict_types=1);

namespace CycleBite\Identity\GetStaffDirectory;

use App\Contracts\QueryInterface;

/**
 * Query to get the staff directory for a tenant.
 */
final readonly class GetStaffDirectoryQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
        public ?string $roleFilter = null,
        public ?string $search = null,
        public int $page = 1,
        public int $perPage = 20,
    ) {
    }
}
