<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetCycleMenuDetail;

use App\Contracts\QueryInterface;

/**
 * Query to get cycle menu details.
 */
final readonly class GetCycleMenuDetailQuery implements QueryInterface
{
    public function __construct(
        public string $cycleMenuId,
        public string $tenantId,
    ) {}
}
