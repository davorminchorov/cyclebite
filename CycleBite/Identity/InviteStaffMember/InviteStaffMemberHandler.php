<?php

declare(strict_types=1);

namespace CycleBite\Identity\InviteStaffMember;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Models\User;
use App\Support\Result\Result;
use Carbon\CarbonImmutable;
use CycleBite\Identity\UserAggregate;
use CycleBite\Identity\UserId;
use Illuminate\Support\Str;

/**
 * Handler for inviting a new staff member.
 */
final class InviteStaffMemberHandler implements CommandHandlerInterface
{
    private const int INVITATION_EXPIRY_DAYS = 7;

    /**
     * Handle the invite staff member command.
     *
     * @param InviteStaffMemberCommand $command
     * @return Result<array{user_id: string, invitation_token: string}>
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof InviteStaffMemberCommand);
        // Check if email already exists in tenant
        $existingUser = User::query()
            ->withoutTenant()
            ->where('tenant_id', $command->tenantId)
            ->where('email', $command->email)
            ->first();

        if ($existingUser !== null) {
            return Result::failure('A user with this email already exists in this organization.');
        }

        $userId = UserId::generate();
        $invitationToken = Str::random(64);
        $invitationExpiresAt = CarbonImmutable::now()->addDays(self::INVITATION_EXPIRY_DAYS);

        $user = UserAggregate::invite(
            userId: $userId,
            tenantId: $command->tenantId,
            email: $command->email,
            name: $command->name,
            role: $command->role,
            invitationToken: $invitationToken,
            invitationExpiresAt: $invitationExpiresAt,
            invitedBy: $command->invitedBy,
        );

        // For now, persist directly to read model (projector will handle this properly later)
        // Use a placeholder password - will be replaced when user accepts invitation
        User::query()->withoutTenant()->create([
            'id' => $userId->toString(),
            'tenant_id' => $command->tenantId,
            'email' => $command->email,
            'name' => $command->name,
            'password' => 'placeholder-' . Str::random(40), // Non-functional placeholder
            'role' => $command->role,
            'status' => 'pending',
            'invitation_token' => $invitationToken,
            'invitation_expires_at' => $invitationExpiresAt,
            'invited_by' => $command->invitedBy,
        ]);

        // Release events for future event store persistence
        $user->releaseEvents();

        return Result::success([
            'user_id' => $userId->toString(),
            'invitation_token' => $invitationToken,
        ]);
    }
}
