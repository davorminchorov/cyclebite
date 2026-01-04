<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetPublishedMenuCalendar;

use App\Contracts\QueryInterface;

/**
 * Query to get the published menu calendar for a date range.
 */
final readonly class GetPublishedMenuCalendarQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
        public ?string $startDate = null,
        public ?string $endDate = null,
    ) {}
}
