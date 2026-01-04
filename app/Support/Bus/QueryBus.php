<?php

declare(strict_types=1);

namespace App\Support\Bus;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use Illuminate\Contracts\Container\Container;

/**
 * Query bus for executing queries via their handlers.
 */
class QueryBus
{
    public function __construct(
        private Container $container,
        private HandlerMap $handlerMap,
    ) {
    }

    /**
     * Execute a query via its handler.
     */
    public function ask(QueryInterface $query): mixed
    {
        $handlerClass = $this->handlerMap->getQueryHandler($query::class);

        /** @var QueryHandlerInterface $handler */
        $handler = $this->container->make($handlerClass);

        return $handler->handle($query);
    }

    /**
     * Alias for ask() method for consistency with CommandBus.
     */
    public function dispatch(QueryInterface $query): mixed
    {
        return $this->ask($query);
    }
}
