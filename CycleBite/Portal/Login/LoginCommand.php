<?php

declare(strict_types=1);

namespace CycleBite\Portal\Login;

use App\Contracts\CommandInterface;

/**
 * Command for customer portal login.
 */
final readonly class LoginCommand implements CommandInterface
{
    public function __construct(
        public string $tenantId,
        public string $email,
        public string $password,
        public ?string $ipAddress = null,
        public ?string $userAgent = null,
    ) {}
}
