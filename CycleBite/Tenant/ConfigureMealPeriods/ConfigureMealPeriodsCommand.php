<?php

declare(strict_types=1);

namespace CycleBite\Tenant\ConfigureMealPeriods;

use App\Contracts\CommandInterface;

/**
 * Command to configure meal periods for a tenant.
 */
final readonly class ConfigureMealPeriodsCommand implements CommandInterface
{
    /**
     * @param array<int, array{name: string, sort_order: int}> $mealPeriods
     */
    public function __construct(
        public string $tenantId,
        public array $mealPeriods,
    ) {}
}
