<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalMenus;

use App\Contracts\QueryInterface;

/**
 * Query to get available menus for a customer in the portal.
 */
final readonly class GetPortalMenusQuery implements QueryInterface
{
    public function __construct(
        public string $customerId,
        public string $tenantId,
    ) {}
}
