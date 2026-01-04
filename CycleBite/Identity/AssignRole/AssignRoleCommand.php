<?php

declare(strict_types=1);

namespace CycleBite\Identity\AssignRole;

use App\Contracts\CommandInterface;
use CycleBite\Identity\UserRole;

/**
 * Command to assign a role to a user.
 */
final readonly class AssignRoleCommand implements CommandInterface
{
    public function __construct(
        public string $userId,
        public UserRole $role,
        public string $assignedBy,
    ) {
    }
}
