<?php

declare(strict_types=1);

namespace CycleBite\Identity\DeactivateUser;

use App\Contracts\CommandInterface;

/**
 * Command to deactivate a user.
 */
final readonly class DeactivateUserCommand implements CommandInterface
{
    public function __construct(
        public string $userId,
        public ?string $reason,
        public string $deactivatedBy,
    ) {
    }
}
