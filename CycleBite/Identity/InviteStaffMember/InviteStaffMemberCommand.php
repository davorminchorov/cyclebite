<?php

declare(strict_types=1);

namespace CycleBite\Identity\InviteStaffMember;

use App\Contracts\CommandInterface;
use CycleBite\Identity\UserRole;

/**
 * Command to invite a new staff member to a tenant.
 */
final readonly class InviteStaffMemberCommand implements CommandInterface
{
    public function __construct(
        public string $tenantId,
        public string $email,
        public string $name,
        public UserRole $role,
        public string $invitedBy,
    ) {
    }
}
