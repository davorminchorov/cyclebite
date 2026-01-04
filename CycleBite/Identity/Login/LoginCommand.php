<?php

declare(strict_types=1);

namespace CycleBite\Identity\Login;

use App\Contracts\CommandInterface;

/**
 * Command to authenticate a user.
 */
final readonly class LoginCommand implements CommandInterface
{
    public function __construct(
        public string $email,
        public string $password,
        public string $ipAddress,
        public string $userAgent,
    ) {
    }
}
