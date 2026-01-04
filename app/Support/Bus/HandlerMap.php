<?php

declare(strict_types=1);

namespace App\Support\Bus;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use InvalidArgumentException;

/**
 * Explicit handler map for command and query routing.
 *
 * This map is configured in a service provider and provides
 * explicit, discoverable routing from commands/queries to handlers.
 */
class HandlerMap
{
    /**
     * @param array<class-string<CommandInterface>, class-string<CommandHandlerInterface>> $commandHandlers
     * @param array<class-string<QueryInterface>, class-string<QueryHandlerInterface>> $queryHandlers
     */
    public function __construct(
        private array $commandHandlers = [],
        private array $queryHandlers = [],
    ) {
    }

    /**
     * Register a command handler.
     *
     * @param class-string<CommandInterface> $command
     * @param class-string<CommandHandlerInterface> $handler
     */
    public function registerCommandHandler(string $command, string $handler): self
    {
        $this->commandHandlers[$command] = $handler;

        return $this;
    }

    /**
     * Register a query handler.
     *
     * @param class-string<QueryInterface> $query
     * @param class-string<QueryHandlerInterface> $handler
     */
    public function registerQueryHandler(string $query, string $handler): self
    {
        $this->queryHandlers[$query] = $handler;

        return $this;
    }

    /**
     * Get the handler class for a command.
     *
     * @param class-string<CommandInterface> $command
     *
     * @return class-string<CommandHandlerInterface>
     *
     * @throws InvalidArgumentException
     */
    public function getCommandHandler(string $command): string
    {
        if (! isset($this->commandHandlers[$command])) {
            throw new InvalidArgumentException(
                sprintf('No handler registered for command [%s]', $command)
            );
        }

        return $this->commandHandlers[$command];
    }

    /**
     * Get the handler class for a query.
     *
     * @param class-string<QueryInterface> $query
     *
     * @return class-string<QueryHandlerInterface>
     *
     * @throws InvalidArgumentException
     */
    public function getQueryHandler(string $query): string
    {
        if (! isset($this->queryHandlers[$query])) {
            throw new InvalidArgumentException(
                sprintf('No handler registered for query [%s]', $query)
            );
        }

        return $this->queryHandlers[$query];
    }

    /**
     * Check if a command handler is registered.
     *
     * @param class-string<CommandInterface> $command
     */
    public function hasCommandHandler(string $command): bool
    {
        return isset($this->commandHandlers[$command]);
    }

    /**
     * Check if a query handler is registered.
     *
     * @param class-string<QueryInterface> $query
     */
    public function hasQueryHandler(string $query): bool
    {
        return isset($this->queryHandlers[$query]);
    }

    /**
     * Get all registered command handlers.
     *
     * @return array<class-string<CommandInterface>, class-string<CommandHandlerInterface>>
     */
    public function getCommandHandlers(): array
    {
        return $this->commandHandlers;
    }

    /**
     * Get all registered query handlers.
     *
     * @return array<class-string<QueryInterface>, class-string<QueryHandlerInterface>>
     */
    public function getQueryHandlers(): array
    {
        return $this->queryHandlers;
    }
}
