<?php

declare(strict_types=1);

namespace Tests\Unit\ValueObjects;

use App\ValueObjects\Money;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_creates_money_from_cents(): void
    {
        $money = new Money(1299);

        $this->assertEquals(1299, $money->amountInCents);
        $this->assertEquals('USD', $money->currency);
    }

    public function test_creates_money_with_currency(): void
    {
        $money = new Money(1000, 'EUR');

        $this->assertEquals('EUR', $money->currency);
    }

    public function test_throws_on_negative_amount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Amount cannot be negative');

        new Money(-100);
    }

    public function test_throws_on_invalid_currency(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Currency must be a 3-letter ISO 4217 code');

        new Money(100, 'INVALID');
    }

    public function test_creates_from_decimal(): void
    {
        $money = Money::fromDecimal(12.99);

        $this->assertEquals(1299, $money->amountInCents);
    }

    public function test_creates_zero_money(): void
    {
        $money = Money::zero();

        $this->assertEquals(0, $money->amountInCents);
        $this->assertTrue($money->isZero());
    }

    public function test_converts_to_decimal(): void
    {
        $money = new Money(1299);

        $this->assertEquals(12.99, $money->toDecimal());
    }

    public function test_formats_as_string(): void
    {
        $money = new Money(1299);

        $this->assertEquals('$12.99', $money->format());
    }

    public function test_adds_money(): void
    {
        $a = new Money(1000);
        $b = new Money(500);
        $result = $a->add($b);

        $this->assertEquals(1500, $result->amountInCents);
    }

    public function test_add_throws_on_currency_mismatch(): void
    {
        $a = new Money(1000, 'USD');
        $b = new Money(500, 'EUR');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Currency mismatch');

        $a->add($b);
    }

    public function test_subtracts_money(): void
    {
        $a = new Money(1000);
        $b = new Money(400);
        $result = $a->subtract($b);

        $this->assertEquals(600, $result->amountInCents);
    }

    public function test_subtract_throws_on_negative_result(): void
    {
        $a = new Money(400);
        $b = new Money(1000);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Result cannot be negative');

        $a->subtract($b);
    }

    public function test_multiplies_money(): void
    {
        $money = new Money(1000);
        $result = $money->multiply(3);

        $this->assertEquals(3000, $result->amountInCents);
    }

    public function test_equals(): void
    {
        $a = new Money(1000, 'USD');
        $b = new Money(1000, 'USD');
        $c = new Money(1000, 'EUR');

        $this->assertTrue($a->equals($b));
        $this->assertFalse($a->equals($c));
    }

    public function test_greater_than(): void
    {
        $a = new Money(1000);
        $b = new Money(500);

        $this->assertTrue($a->greaterThan($b));
        $this->assertFalse($b->greaterThan($a));
    }

    public function test_less_than(): void
    {
        $a = new Money(500);
        $b = new Money(1000);

        $this->assertTrue($a->lessThan($b));
        $this->assertFalse($b->lessThan($a));
    }
}
