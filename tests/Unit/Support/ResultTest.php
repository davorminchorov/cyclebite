<?php

declare(strict_types=1);

namespace Tests\Unit\Support;

use App\Support\Result\Result;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class ResultTest extends TestCase
{
    public function test_success_result_is_successful(): void
    {
        $result = Result::success('value');

        $this->assertTrue($result->isSuccess());
        $this->assertFalse($result->isFailure());
        $this->assertEquals('value', $result->getValue());
        $this->assertNull($result->getError());
    }

    public function test_success_result_with_null_value(): void
    {
        $result = Result::success();

        $this->assertTrue($result->isSuccess());
        $this->assertNull($result->getValue());
    }

    public function test_failure_result_is_failure(): void
    {
        $result = Result::failure('Something went wrong');

        $this->assertTrue($result->isFailure());
        $this->assertFalse($result->isSuccess());
        $this->assertEquals('Something went wrong', $result->getError());
        $this->assertNull($result->getValue());
    }

    public function test_failure_result_with_error_code(): void
    {
        $result = Result::failure('Not found', 'not_found');

        $this->assertEquals('not_found', $result->getErrorCode());
    }

    public function test_map_transforms_success_value(): void
    {
        $result = Result::success(5);
        $mapped = $result->map(fn ($x) => $x * 2);

        $this->assertTrue($mapped->isSuccess());
        $this->assertEquals(10, $mapped->getValue());
    }

    public function test_map_does_not_transform_failure(): void
    {
        $result = Result::failure('error');
        $mapped = $result->map(fn ($x) => $x * 2);

        $this->assertTrue($mapped->isFailure());
        $this->assertEquals('error', $mapped->getError());
    }

    public function test_flat_map_chains_results(): void
    {
        $result = Result::success(5);
        $chained = $result->flatMap(fn ($x) => Result::success($x * 2));

        $this->assertTrue($chained->isSuccess());
        $this->assertEquals(10, $chained->getValue());
    }

    public function test_flat_map_short_circuits_on_failure(): void
    {
        $result = Result::failure('first error');
        $chained = $result->flatMap(fn ($x) => Result::success($x * 2));

        $this->assertTrue($chained->isFailure());
        $this->assertEquals('first error', $chained->getError());
    }

    public function test_get_or_default_returns_value_on_success(): void
    {
        $result = Result::success('value');

        $this->assertEquals('value', $result->getOrDefault('default'));
    }

    public function test_get_or_default_returns_default_on_failure(): void
    {
        $result = Result::failure('error');

        $this->assertEquals('default', $result->getOrDefault('default'));
    }

    public function test_get_or_throw_returns_value_on_success(): void
    {
        $result = Result::success('value');

        $this->assertEquals('value', $result->getOrThrow());
    }

    public function test_get_or_throw_throws_on_failure(): void
    {
        $result = Result::failure('Something went wrong');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Something went wrong');

        $result->getOrThrow();
    }
}
