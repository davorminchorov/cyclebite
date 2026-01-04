<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetKitchenDisplay;

use App\Contracts\QueryInterface;

/**
 * Query to get orders for kitchen display.
 */
final readonly class GetKitchenDisplayQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
        public ?string $date = null,
    ) {}
}
