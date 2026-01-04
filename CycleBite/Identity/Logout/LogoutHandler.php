<?php

declare(strict_types=1);

namespace CycleBite\Identity\Logout;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Models\User;
use App\Support\Result\Result;

/**
 * Handler for user logout.
 */
final class LogoutHandler implements CommandHandlerInterface
{
    /**
     * Handle the logout command.
     *
     * @param LogoutCommand $command
     * @return Result<null>
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof LogoutCommand);
        $user = User::query()
            ->withoutTenant()
            ->find($command->userId);

        if ($user === null) {
            return Result::failure('User not found.');
        }

        // Revoke all tokens for this user
        $user->tokens()->delete();

        return Result::success(null);
    }
}
