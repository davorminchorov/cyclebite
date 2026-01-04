<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

/**
 * Change request status enum.
 *
 * Used for order modification and cancellation requests.
 */
enum ChangeRequestStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    /**
     * Check if the request is pending.
     */
    public function isPending(): bool
    {
        return $this === self::Pending;
    }

    /**
     * Check if the request has been resolved.
     */
    public function isResolved(): bool
    {
        return in_array($this, [self::Approved, self::Rejected], true);
    }

    /**
     * Get the display label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Approved => 'Approved',
            self::Rejected => 'Rejected',
        };
    }
}
