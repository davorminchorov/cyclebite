<?php

declare(strict_types=1);

namespace CycleBite\Identity\AcceptInvitation;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Models\User;
use App\Support\Result\Result;
use CycleBite\Identity\UserStatus;
use Illuminate\Support\Facades\Hash;

/**
 * Handler for accepting an invitation.
 */
final class AcceptInvitationHandler implements CommandHandlerInterface
{
    /**
     * Handle the accept invitation command.
     *
     * @param AcceptInvitationCommand $command
     * @return Result<array{user_id: string}>
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof AcceptInvitationCommand);
        $user = User::query()
            ->withoutTenant()
            ->where('invitation_token', $command->invitationToken)
            ->first();

        if ($user === null) {
            return Result::failure('Invalid invitation token.');
        }

        if ($user->status !== UserStatus::Pending) {
            return Result::failure('This invitation has already been accepted.');
        }

        if ($user->isInvitationExpired()) {
            return Result::failure('This invitation has expired.');
        }

        // Update user to active status
        $user->update([
            'password' => Hash::make($command->password),
            'status' => UserStatus::Active,
            'invitation_token' => null,
            'invitation_expires_at' => null,
            'email_verified_at' => now(),
        ]);

        return Result::success([
            'user_id' => $user->id,
        ]);
    }
}
