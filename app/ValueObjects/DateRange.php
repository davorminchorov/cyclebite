<?php

declare(strict_types=1);

namespace App\ValueObjects;

use Carbon\CarbonImmutable;
use InvalidArgumentException;

/**
 * Date range value object.
 */
readonly class DateRange
{
    public function __construct(
        public CarbonImmutable $start,
        public CarbonImmutable $end,
    ) {
        if ($end->isBefore($start)) {
            throw new InvalidArgumentException('End date must be after or equal to start date');
        }
    }

    /**
     * Create from date strings.
     */
    public static function fromStrings(string $start, string $end): self
    {
        return new self(
            start: CarbonImmutable::parse($start)->startOfDay(),
            end: CarbonImmutable::parse($end)->endOfDay(),
        );
    }

    /**
     * Create a range for a single day.
     */
    public static function singleDay(CarbonImmutable|string $date): self
    {
        $carbon = $date instanceof CarbonImmutable
            ? $date
            : CarbonImmutable::parse($date);

        return new self(
            start: $carbon->startOfDay(),
            end: $carbon->endOfDay(),
        );
    }

    /**
     * Get the number of days in the range (inclusive).
     */
    public function days(): int
    {
        return (int) $this->start->diffInDays($this->end) + 1;
    }

    /**
     * Check if a date is within this range.
     */
    public function contains(CarbonImmutable|string $date): bool
    {
        $carbon = $date instanceof CarbonImmutable
            ? $date
            : CarbonImmutable::parse($date);

        return $carbon->between($this->start, $this->end);
    }

    /**
     * Check if this range overlaps with another.
     */
    public function overlaps(DateRange $other): bool
    {
        return $this->start <= $other->end && $this->end >= $other->start;
    }

    /**
     * Check if this range equals another.
     */
    public function equals(DateRange $other): bool
    {
        return $this->start->eq($other->start) && $this->end->eq($other->end);
    }

    /**
     * Get all dates in the range as an array.
     *
     * @return array<CarbonImmutable>
     */
    public function toArray(): array
    {
        $dates = [];
        $current = $this->start;

        while ($current <= $this->end) {
            $dates[] = $current;
            $current = $current->addDay();
        }

        return $dates;
    }
}
