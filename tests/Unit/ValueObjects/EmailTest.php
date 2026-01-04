<?php

declare(strict_types=1);

namespace Tests\Unit\ValueObjects;

use App\ValueObjects\Email;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class EmailTest extends TestCase
{
    public function test_creates_valid_email(): void
    {
        $email = new Email('user@example.com');

        $this->assertEquals('user@example.com', $email->value);
    }

    public function test_throws_on_invalid_email(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid email address');

        new Email('not-an-email');
    }

    public function test_gets_local_part(): void
    {
        $email = new Email('user@example.com');

        $this->assertEquals('user', $email->localPart());
    }

    public function test_gets_domain(): void
    {
        $email = new Email('user@example.com');

        $this->assertEquals('example.com', $email->domain());
    }

    public function test_normalizes_to_lowercase(): void
    {
        $email = new Email('User@Example.COM');
        $normalized = $email->normalized();

        $this->assertEquals('user@example.com', $normalized->value);
    }

    public function test_equals_is_case_insensitive(): void
    {
        $a = new Email('User@Example.com');
        $b = new Email('user@example.com');

        $this->assertTrue($a->equals($b));
    }

    public function test_converts_to_string(): void
    {
        $email = new Email('user@example.com');

        $this->assertEquals('user@example.com', (string) $email);
        $this->assertEquals('user@example.com', $email->toString());
    }
}
