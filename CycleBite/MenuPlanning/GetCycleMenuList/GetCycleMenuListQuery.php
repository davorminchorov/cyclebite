<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetCycleMenuList;

use App\Contracts\QueryInterface;

/**
 * Query to get a list of cycle menus.
 */
final readonly class GetCycleMenuListQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
        public ?string $status = null,
        public int $page = 1,
        public int $perPage = 20,
    ) {}
}
