<?php

declare(strict_types=1);

namespace CycleBite\Identity;

use App\Models\User;
use App\Support\EventSourcing\Projector;

/**
 * Projector that builds the User read model from domain events.
 */
class UserProjector extends Projector
{
    /**
     * Handle StaffMemberInvited event.
     */
    public function onStaffMemberInvited(StaffMemberInvited $event): void
    {
        User::query()->withoutTenant()->create([
            'id' => $event->userId,
            'tenant_id' => $event->tenantId,
            'email' => $event->email,
            'name' => $event->name,
            'role' => $event->role,
            'status' => UserStatus::Pending->value,
            'invitation_token' => $event->invitationToken,
            'invitation_expires_at' => $event->invitationExpiresAt,
            'invited_by' => $event->invitedBy,
        ]);
    }

    /**
     * Handle StaffMemberRegistered event.
     */
    public function onStaffMemberRegistered(StaffMemberRegistered $event): void
    {
        User::query()
            ->withoutTenant()
            ->where('id', $event->userId)
            ->update([
                'status' => UserStatus::Active->value,
                'invitation_token' => null,
                'invitation_expires_at' => null,
                'email_verified_at' => $event->registeredAt,
            ]);
    }

    /**
     * Handle RoleAssigned event.
     */
    public function onRoleAssigned(RoleAssigned $event): void
    {
        User::query()
            ->withoutTenant()
            ->where('id', $event->userId)
            ->update([
                'role' => $event->newRole,
            ]);
    }

    /**
     * Handle UserDeactivated event.
     */
    public function onUserDeactivated(UserDeactivated $event): void
    {
        $user = User::query()
            ->withoutTenant()
            ->find($event->userId);

        if ($user !== null) {
            $user->update([
                'status' => UserStatus::Deactivated->value,
            ]);
            $user->delete();
        }
    }
}
