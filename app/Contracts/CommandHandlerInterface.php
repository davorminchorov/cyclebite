<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Support\Result\Result;

/**
 * Interface for command handlers.
 *
 * Each command has exactly one handler that processes it.
 */
interface CommandHandlerInterface
{
    /**
     * Handle the command and return a result.
     */
    public function handle(CommandInterface $command): Result;
}
