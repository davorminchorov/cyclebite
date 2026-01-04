<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

/**
 * Enum representing the status of a cycle menu.
 */
enum MenuStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Approved = 'approved';
    case Published = 'published';
    case Paused = 'paused';
    case Archived = 'archived';

    /**
     * Check if this status can transition to the given status.
     */
    public function canTransitionTo(self $newStatus): bool
    {
        return match ($this) {
            self::Draft => in_array($newStatus, [self::PendingReview], true),
            self::PendingReview => in_array($newStatus, [self::Approved, self::Draft], true),
            self::Approved => in_array($newStatus, [self::Published, self::Draft], true),
            self::Published => in_array($newStatus, [self::Paused, self::Archived], true),
            self::Paused => in_array($newStatus, [self::Published, self::Archived], true),
            self::Archived => false,
        };
    }

    /**
     * Check if this status allows editing.
     */
    public function isEditable(): bool
    {
        return $this === self::Draft;
    }

    /**
     * Check if this status is in an active state (published or paused).
     */
    public function isActive(): bool
    {
        return in_array($this, [self::Published, self::Paused], true);
    }

    /**
     * Get the label for display.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::PendingReview => 'Pending Review',
            self::Approved => 'Approved',
            self::Published => 'Published',
            self::Paused => 'Paused',
            self::Archived => 'Archived',
        };
    }
}
