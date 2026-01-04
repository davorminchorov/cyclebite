<?php

declare(strict_types=1);

namespace CycleBite\Identity;

/**
 * Event recorded when a staff member is invited to join a tenant.
 */
final readonly class StaffMemberInvited
{
    public function __construct(
        public string $userId,
        public string $tenantId,
        public string $email,
        public string $name,
        public string $role,
        public string $invitationToken,
        public string $invitationExpiresAt,
        public string $invitedBy,
        public string $invitedAt,
    ) {
    }

    public function eventType(): string
    {
        return 'identity.staff_member_invited';
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'user_id' => $this->userId,
            'tenant_id' => $this->tenantId,
            'email' => $this->email,
            'name' => $this->name,
            'role' => $this->role,
            'invitation_token' => $this->invitationToken,
            'invitation_expires_at' => $this->invitationExpiresAt,
            'invited_by' => $this->invitedBy,
            'invited_at' => $this->invitedAt,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            userId: $payload['user_id'],
            tenantId: $payload['tenant_id'],
            email: $payload['email'],
            name: $payload['name'],
            role: $payload['role'],
            invitationToken: $payload['invitation_token'],
            invitationExpiresAt: $payload['invitation_expires_at'],
            invitedBy: $payload['invited_by'],
            invitedAt: $payload['invited_at'],
        );
    }
}
