<?php

declare(strict_types=1);

namespace CycleBite\Identity\Logout;

use App\Contracts\CommandInterface;

/**
 * Command to log out a user.
 */
final readonly class LogoutCommand implements CommandInterface
{
    public function __construct(
        public string $userId,
    ) {
    }
}
