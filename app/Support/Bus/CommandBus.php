<?php

declare(strict_types=1);

namespace App\Support\Bus;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use Illuminate\Contracts\Container\Container;

/**
 * Command bus for dispatching commands to their handlers.
 */
class CommandBus
{
    public function __construct(
        private Container $container,
        private HandlerMap $handlerMap,
    ) {
    }

    /**
     * Dispatch a command to its handler.
     */
    public function dispatch(CommandInterface $command): Result
    {
        $handlerClass = $this->handlerMap->getCommandHandler($command::class);

        /** @var CommandHandlerInterface $handler */
        $handler = $this->container->make($handlerClass);

        return $handler->handle($command);
    }
}
