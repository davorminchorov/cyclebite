<?php

declare(strict_types=1);

namespace CycleBite\Identity;

use App\Support\EventSourcing\AggregateRoot;
use Carbon\CarbonImmutable;

/**
 * User aggregate root.
 *
 * Manages user lifecycle through event sourcing.
 */
class UserAggregate extends AggregateRoot
{
    private string $tenantId = '';
    private string $email = '';
    private string $name = '';
    private UserRole $role = UserRole::KitchenStaff;
    private UserStatus $status = UserStatus::Pending;
    private ?string $invitationToken = null;
    private ?CarbonImmutable $invitationExpiresAt = null;

    /**
     * Invite a new staff member.
     */
    public static function invite(
        UserId $userId,
        string $tenantId,
        string $email,
        string $name,
        UserRole $role,
        string $invitationToken,
        CarbonImmutable $invitationExpiresAt,
        string $invitedBy,
    ): self {
        $user = new self($userId);

        $user->recordThat(new StaffMemberInvited(
            userId: $userId->toString(),
            tenantId: $tenantId,
            email: $email,
            name: $name,
            role: $role->value,
            invitationToken: $invitationToken,
            invitationExpiresAt: $invitationExpiresAt->toIso8601String(),
            invitedBy: $invitedBy,
            invitedAt: CarbonImmutable::now()->toIso8601String(),
        ));

        return $user;
    }

    /**
     * Accept the invitation and complete registration.
     */
    public function acceptInvitation(string $providedToken): void
    {
        $this->assertCanAcceptInvitation($providedToken);

        $this->recordThat(new StaffMemberRegistered(
            userId: $this->aggregateRootId()->toString(),
            registeredAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Record a login event.
     */
    public function login(string $ipAddress, string $userAgent): void
    {
        $this->assertCanLogin();

        $this->recordThat(new UserLoggedIn(
            userId: $this->aggregateRootId()->toString(),
            ipAddress: $ipAddress,
            userAgent: $userAgent,
            loggedInAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Record a logout event.
     */
    public function logout(): void
    {
        $this->recordThat(new UserLoggedOut(
            userId: $this->aggregateRootId()->toString(),
            loggedOutAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Record a token refresh event.
     */
    public function refreshToken(): void
    {
        $this->assertCanLogin();

        $this->recordThat(new TokenRefreshed(
            userId: $this->aggregateRootId()->toString(),
            refreshedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Assign a new role to the user.
     */
    public function assignRole(UserRole $newRole, string $assignedBy): void
    {
        $this->assertIsActive();

        if ($this->role === $newRole) {
            return; // No change needed
        }

        $this->recordThat(new RoleAssigned(
            userId: $this->aggregateRootId()->toString(),
            previousRole: $this->role->value,
            newRole: $newRole->value,
            assignedBy: $assignedBy,
            assignedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Deactivate the user.
     */
    public function deactivate(?string $reason, string $deactivatedBy): void
    {
        $this->assertIsActive();

        $this->recordThat(new UserDeactivated(
            userId: $this->aggregateRootId()->toString(),
            reason: $reason,
            deactivatedBy: $deactivatedBy,
            deactivatedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Apply StaffMemberInvited event.
     */
    protected function applyStaffMemberInvited(StaffMemberInvited $event): void
    {
        $this->tenantId = $event->tenantId;
        $this->email = $event->email;
        $this->name = $event->name;
        $this->role = UserRole::from($event->role);
        $this->status = UserStatus::Pending;
        $this->invitationToken = $event->invitationToken;
        $this->invitationExpiresAt = CarbonImmutable::parse($event->invitationExpiresAt);
    }

    /**
     * Apply StaffMemberRegistered event.
     */
    protected function applyStaffMemberRegistered(StaffMemberRegistered $event): void
    {
        $this->status = UserStatus::Active;
        $this->invitationToken = null;
        $this->invitationExpiresAt = null;
    }

    /**
     * Apply RoleAssigned event.
     */
    protected function applyRoleAssigned(RoleAssigned $event): void
    {
        $this->role = UserRole::from($event->newRole);
    }

    /**
     * Apply UserDeactivated event.
     */
    protected function applyUserDeactivated(UserDeactivated $event): void
    {
        $this->status = UserStatus::Deactivated;
    }

    /**
     * Assert that the user can accept an invitation.
     *
     * @throws \DomainException
     */
    private function assertCanAcceptInvitation(string $providedToken): void
    {
        if ($this->status !== UserStatus::Pending) {
            throw new \DomainException('User has already accepted the invitation.');
        }

        if ($this->invitationToken !== $providedToken) {
            throw new \DomainException('Invalid invitation token.');
        }

        if ($this->invitationExpiresAt !== null && $this->invitationExpiresAt->isPast()) {
            throw new \DomainException('Invitation has expired.');
        }
    }

    /**
     * Assert that the user can log in.
     *
     * @throws \DomainException
     */
    private function assertCanLogin(): void
    {
        if (! $this->status->canLogin()) {
            throw new \DomainException('User is not allowed to log in.');
        }
    }

    /**
     * Assert that the user is active.
     *
     * @throws \DomainException
     */
    private function assertIsActive(): void
    {
        if ($this->status !== UserStatus::Active) {
            throw new \DomainException('User is not active.');
        }
    }
}
