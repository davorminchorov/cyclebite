<?php

declare(strict_types=1);

namespace CycleBite\Identity\GetUserPermissions;

use App\Contracts\QueryInterface;

/**
 * Query to get the current user's permissions.
 */
final readonly class GetUserPermissionsQuery implements QueryInterface
{
    public function __construct(
        public string $userId,
    ) {
    }
}
