<?php

declare(strict_types=1);

namespace CycleBite\Identity\Register;

use App\Contracts\CommandInterface;

/**
 * Command to register a new user and tenant.
 */
final readonly class RegisterCommand implements CommandInterface
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $ipAddress,
        public string $userAgent,
    ) {}
}
