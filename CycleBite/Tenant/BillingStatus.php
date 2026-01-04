<?php

declare(strict_types=1);

namespace CycleBite\Tenant;

/**
 * Billing status for tenants.
 */
enum BillingStatus: string
{
    case Active = 'active';
    case Trial = 'trial';
    case PastDue = 'past_due';
    case Suspended = 'suspended';
    case Cancelled = 'cancelled';

    /**
     * Check if the tenant can operate normally.
     */
    public function canOperate(): bool
    {
        return match ($this) {
            self::Active, self::Trial, self::PastDue => true,
            self::Suspended, self::Cancelled => false,
        };
    }

    /**
     * Check if this status requires attention.
     */
    public function needsAttention(): bool
    {
        return match ($this) {
            self::PastDue, self::Suspended => true,
            default => false,
        };
    }
}
