<?php

declare(strict_types=1);

namespace CycleBite\Identity\AssignRole;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Models\User;
use App\Support\Result\Result;
use CycleBite\Identity\UserStatus;

/**
 * Handler for assigning a role to a user.
 */
final class AssignRoleHandler implements CommandHandlerInterface
{
    /**
     * Handle the assign role command.
     *
     * @param AssignRoleCommand $command
     * @return Result<array{user_id: string, role: string}>
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof AssignRoleCommand);
        $user = User::query()
            ->withoutTenant()
            ->find($command->userId);

        if ($user === null) {
            return Result::failure('User not found.');
        }

        if ($user->status !== UserStatus::Active) {
            return Result::failure('Cannot assign role to inactive user.');
        }

        if ($user->role === $command->role) {
            return Result::success([
                'user_id' => $user->id,
                'role' => $command->role->value,
            ]);
        }

        $user->update([
            'role' => $command->role,
        ]);

        return Result::success([
            'user_id' => $user->id,
            'role' => $command->role->value,
        ]);
    }
}
