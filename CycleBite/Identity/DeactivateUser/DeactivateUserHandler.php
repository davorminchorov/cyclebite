<?php

declare(strict_types=1);

namespace CycleBite\Identity\DeactivateUser;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Models\User;
use App\Support\Result\Result;
use CycleBite\Identity\UserStatus;

/**
 * Handler for deactivating a user.
 */
final class DeactivateUserHandler implements CommandHandlerInterface
{
    /**
     * Handle the deactivate user command.
     *
     * @param DeactivateUserCommand $command
     * @return Result<array{user_id: string}>
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof DeactivateUserCommand);
        $user = User::query()
            ->withoutTenant()
            ->find($command->userId);

        if ($user === null) {
            return Result::failure('User not found.');
        }

        if ($user->status === UserStatus::Deactivated || $user->trashed()) {
            return Result::failure('User is already deactivated.');
        }

        // Cannot deactivate yourself
        if ($user->id === $command->deactivatedBy) {
            return Result::failure('You cannot deactivate your own account.');
        }

        // Update status and soft delete
        $user->update([
            'status' => UserStatus::Deactivated,
        ]);
        $user->delete();

        // Revoke all tokens
        $user->tokens()->delete();

        return Result::success([
            'user_id' => $user->id,
        ]);
    }
}
