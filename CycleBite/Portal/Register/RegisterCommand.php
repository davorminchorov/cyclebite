<?php

declare(strict_types=1);

namespace CycleBite\Portal\Register;

use App\Contracts\CommandInterface;

/**
 * Command for customer portal registration.
 */
final readonly class RegisterCommand implements CommandInterface
{
    public function __construct(
        public string $tenantId,
        public string $email,
        public string $password,
        public string $name,
        public ?string $phone = null,
    ) {}
}
