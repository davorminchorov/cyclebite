<?php

declare(strict_types=1);

namespace CycleBite\Portal\Logout;

use App\Contracts\CommandInterface;

/**
 * Command for customer portal logout.
 */
final readonly class LogoutCommand implements CommandInterface
{
    public function __construct(
        public string $customerId,
        public string $tenantId,
    ) {}
}
