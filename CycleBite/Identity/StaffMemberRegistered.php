<?php

declare(strict_types=1);

namespace CycleBite\Identity;

/**
 * Event recorded when a staff member completes registration by accepting an invitation.
 */
final readonly class StaffMemberRegistered
{
    public function __construct(
        public string $userId,
        public string $registeredAt,
    ) {
    }

    public function eventType(): string
    {
        return 'identity.staff_member_registered';
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'user_id' => $this->userId,
            'registered_at' => $this->registeredAt,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            userId: $payload['user_id'],
            registeredAt: $payload['registered_at'],
        );
    }
}
