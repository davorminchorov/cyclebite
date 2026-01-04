<?php

declare(strict_types=1);

namespace CycleBite\Identity;

/**
 * User account status.
 */
enum UserStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Deactivated = 'deactivated';

    /**
     * Get the display label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending Invitation',
            self::Active => 'Active',
            self::Deactivated => 'Deactivated',
        };
    }

    /**
     * Check if the user can log in.
     */
    public function canLogin(): bool
    {
        return $this === self::Active;
    }

    /**
     * Check if the user can accept an invitation.
     */
    public function canAcceptInvitation(): bool
    {
        return $this === self::Pending;
    }
}
