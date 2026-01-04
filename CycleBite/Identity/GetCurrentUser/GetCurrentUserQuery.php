<?php

declare(strict_types=1);

namespace CycleBite\Identity\GetCurrentUser;

use App\Contracts\QueryInterface;

/**
 * Query for getting the current authenticated user.
 */
final readonly class GetCurrentUserQuery implements QueryInterface
{
    public function __construct(
        public string $userId,
    ) {
    }
}
