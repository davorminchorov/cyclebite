<?php

declare(strict_types=1);

namespace Tests\Unit\ValueObjects;

use App\ValueObjects\DateRange;
use Carbon\CarbonImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class DateRangeTest extends TestCase
{
    public function test_creates_date_range(): void
    {
        $start = CarbonImmutable::parse('2026-01-01');
        $end = CarbonImmutable::parse('2026-01-07');

        $range = new DateRange($start, $end);

        $this->assertTrue($range->start->isSameDay($start));
        $this->assertTrue($range->end->isSameDay($end));
    }

    public function test_throws_when_end_before_start(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('End date must be after or equal to start date');

        new DateRange(
            CarbonImmutable::parse('2026-01-07'),
            CarbonImmutable::parse('2026-01-01')
        );
    }

    public function test_creates_from_strings(): void
    {
        $range = DateRange::fromStrings('2026-01-01', '2026-01-07');

        $this->assertEquals('2026-01-01', $range->start->format('Y-m-d'));
        $this->assertEquals('2026-01-07', $range->end->format('Y-m-d'));
    }

    public function test_creates_single_day(): void
    {
        $range = DateRange::singleDay('2026-01-15');

        $this->assertEquals(1, $range->days());
        $this->assertEquals('2026-01-15', $range->start->format('Y-m-d'));
    }

    public function test_counts_days_inclusive(): void
    {
        $range = DateRange::fromStrings('2026-01-01', '2026-01-07');

        $this->assertEquals(7, $range->days());
    }

    public function test_contains_date(): void
    {
        $range = DateRange::fromStrings('2026-01-01', '2026-01-07');

        $this->assertTrue($range->contains('2026-01-01'));
        $this->assertTrue($range->contains('2026-01-04'));
        $this->assertTrue($range->contains('2026-01-07'));
        $this->assertFalse($range->contains('2025-12-31'));
        $this->assertFalse($range->contains('2026-01-08'));
    }

    public function test_overlaps(): void
    {
        $a = DateRange::fromStrings('2026-01-01', '2026-01-07');
        $b = DateRange::fromStrings('2026-01-05', '2026-01-10');
        $c = DateRange::fromStrings('2026-01-08', '2026-01-15');

        $this->assertTrue($a->overlaps($b));
        $this->assertFalse($a->overlaps($c));
    }

    public function test_equals(): void
    {
        $a = DateRange::fromStrings('2026-01-01', '2026-01-07');
        $b = DateRange::fromStrings('2026-01-01', '2026-01-07');
        $c = DateRange::fromStrings('2026-01-02', '2026-01-07');

        $this->assertTrue($a->equals($b));
        $this->assertFalse($a->equals($c));
    }

    public function test_to_array(): void
    {
        $range = DateRange::fromStrings('2026-01-01', '2026-01-03');
        $dates = $range->toArray();

        $this->assertCount(3, $dates);
        $this->assertEquals('2026-01-01', $dates[0]->format('Y-m-d'));
        $this->assertEquals('2026-01-02', $dates[1]->format('Y-m-d'));
        $this->assertEquals('2026-01-03', $dates[2]->format('Y-m-d'));
    }
}
