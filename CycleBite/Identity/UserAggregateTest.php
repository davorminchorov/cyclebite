<?php

declare(strict_types=1);

namespace CycleBite\Identity;

use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class UserAggregateTest extends TestCase
{
    public function test_can_invite_staff_member(): void
    {
        $userId = UserId::fromString('123456789');

        $user = UserAggregate::invite(
            userId: $userId,
            tenantId: 'tenant-123',
            email: 'test@example.com',
            name: 'Test User',
            role: UserRole::KitchenStaff,
            invitationToken: 'token123',
            invitationExpiresAt: CarbonImmutable::now()->addDays(7),
            invitedBy: 'admin-123',
        );

        $events = $user->releaseEvents();

        $this->assertCount(1, $events);
        $this->assertInstanceOf(StaffMemberInvited::class, $events[0]->payload());

        $event = $events[0]->payload();
        $this->assertEquals('test@example.com', $event->email);
        $this->assertEquals('Test User', $event->name);
        $this->assertEquals(UserRole::KitchenStaff->value, $event->role);
    }

    public function test_can_accept_invitation(): void
    {
        $userId = UserId::fromString('123456789');

        $invitationToken = 'valid-token';
        $user = UserAggregate::invite(
            userId: $userId,
            tenantId: 'tenant-123',
            email: 'test@example.com',
            name: 'Test User',
            role: UserRole::KitchenStaff,
            invitationToken: $invitationToken,
            invitationExpiresAt: CarbonImmutable::now()->addDays(7),
            invitedBy: 'admin-123',
        );

        $user->acceptInvitation($invitationToken);

        $events = $user->releaseEvents();

        $this->assertCount(2, $events);
        $this->assertInstanceOf(StaffMemberRegistered::class, $events[1]->payload());
    }

    public function test_cannot_accept_invitation_with_wrong_token(): void
    {
        $userId = UserId::fromString('123456789');

        $user = UserAggregate::invite(
            userId: $userId,
            tenantId: 'tenant-123',
            email: 'test@example.com',
            name: 'Test User',
            role: UserRole::KitchenStaff,
            invitationToken: 'correct-token',
            invitationExpiresAt: CarbonImmutable::now()->addDays(7),
            invitedBy: 'admin-123',
        );

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Invalid invitation token.');

        $user->acceptInvitation('wrong-token');
    }

    public function test_cannot_accept_expired_invitation(): void
    {
        $userId = UserId::fromString('123456789');

        $user = UserAggregate::invite(
            userId: $userId,
            tenantId: 'tenant-123',
            email: 'test@example.com',
            name: 'Test User',
            role: UserRole::KitchenStaff,
            invitationToken: 'token',
            invitationExpiresAt: CarbonImmutable::now()->subDays(1),
            invitedBy: 'admin-123',
        );

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Invitation has expired.');

        $user->acceptInvitation('token');
    }

    public function test_cannot_assign_role_to_inactive_user(): void
    {
        $userId = UserId::fromString('123456789');

        $user = UserAggregate::invite(
            userId: $userId,
            tenantId: 'tenant-123',
            email: 'test@example.com',
            name: 'Test User',
            role: UserRole::KitchenStaff,
            invitationToken: 'token',
            invitationExpiresAt: CarbonImmutable::now()->addDays(7),
            invitedBy: 'admin-123',
        );

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('User is not active.');

        $user->assignRole(UserRole::Admin, 'admin-123');
    }

    public function test_can_deactivate_active_user(): void
    {
        $userId = UserId::fromString('123456789');

        $invitationToken = 'token';
        $user = UserAggregate::invite(
            userId: $userId,
            tenantId: 'tenant-123',
            email: 'test@example.com',
            name: 'Test User',
            role: UserRole::KitchenStaff,
            invitationToken: $invitationToken,
            invitationExpiresAt: CarbonImmutable::now()->addDays(7),
            invitedBy: 'admin-123',
        );

        $user->acceptInvitation($invitationToken);
        $user->deactivate('No longer needed', 'admin-123');

        $events = $user->releaseEvents();

        $this->assertCount(3, $events);
        $this->assertInstanceOf(UserDeactivated::class, $events[2]->payload());
    }
}
