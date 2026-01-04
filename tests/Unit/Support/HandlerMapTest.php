<?php

declare(strict_types=1);

namespace Tests\Unit\Support;

use App\Contracts\CommandInterface;
use App\Contracts\QueryInterface;
use App\Support\Bus\HandlerMap;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class HandlerMapTest extends TestCase
{
    public function test_registers_command_handler(): void
    {
        $map = new HandlerMap;
        $map->registerCommandHandler('TestCommand', 'TestCommandHandler');

        $this->assertTrue($map->hasCommandHandler('TestCommand'));
        $this->assertEquals('TestCommandHandler', $map->getCommandHandler('TestCommand'));
    }

    public function test_registers_query_handler(): void
    {
        $map = new HandlerMap;
        $map->registerQueryHandler('TestQuery', 'TestQueryHandler');

        $this->assertTrue($map->hasQueryHandler('TestQuery'));
        $this->assertEquals('TestQueryHandler', $map->getQueryHandler('TestQuery'));
    }

    public function test_throws_when_command_handler_not_registered(): void
    {
        $map = new HandlerMap;

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('No handler registered for command [NonExistentCommand]');

        $map->getCommandHandler('NonExistentCommand');
    }

    public function test_throws_when_query_handler_not_registered(): void
    {
        $map = new HandlerMap;

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('No handler registered for query [NonExistentQuery]');

        $map->getQueryHandler('NonExistentQuery');
    }

    public function test_initializes_with_handlers(): void
    {
        $map = new HandlerMap(
            commandHandlers: ['Cmd1' => 'Handler1', 'Cmd2' => 'Handler2'],
            queryHandlers: ['Query1' => 'QueryHandler1']
        );

        $this->assertCount(2, $map->getCommandHandlers());
        $this->assertCount(1, $map->getQueryHandlers());
    }

    public function test_has_command_handler_returns_false_for_unregistered(): void
    {
        $map = new HandlerMap;

        $this->assertFalse($map->hasCommandHandler('NotRegistered'));
    }

    public function test_has_query_handler_returns_false_for_unregistered(): void
    {
        $map = new HandlerMap;

        $this->assertFalse($map->hasQueryHandler('NotRegistered'));
    }
}
