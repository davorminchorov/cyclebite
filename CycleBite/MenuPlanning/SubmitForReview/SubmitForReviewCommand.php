<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\SubmitForReview;

use App\Contracts\CommandInterface;

/**
 * Command to submit a menu for review.
 */
final readonly class SubmitForReviewCommand implements CommandInterface
{
    public function __construct(
        public string $cycleMenuId,
        public string $submittedBy,
    ) {}
}
