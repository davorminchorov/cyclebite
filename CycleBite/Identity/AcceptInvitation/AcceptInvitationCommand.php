<?php

declare(strict_types=1);

namespace CycleBite\Identity\AcceptInvitation;

use App\Contracts\CommandInterface;

/**
 * Command to accept an invitation and complete registration.
 */
final readonly class AcceptInvitationCommand implements CommandInterface
{
    public function __construct(
        public string $invitationToken,
        public string $password,
    ) {
    }
}
