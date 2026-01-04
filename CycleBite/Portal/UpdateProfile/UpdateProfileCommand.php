<?php

declare(strict_types=1);

namespace CycleBite\Portal\UpdateProfile;

use App\Contracts\CommandInterface;

/**
 * Command for updating customer profile through the portal.
 */
final readonly class UpdateProfileCommand implements CommandInterface
{
    public function __construct(
        public string $customerId,
        public string $tenantId,
        public ?string $name = null,
        public ?string $phone = null,
        public ?string $address = null,
    ) {}
}
