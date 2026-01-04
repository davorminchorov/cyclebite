<?php

declare(strict_types=1);

namespace App\Services;

use App\Scopes\TenantContext;
use Illuminate\Http\Request;

/**
 * Service for creating audit entries.
 *
 * Used by domain event listeners to record audit information.
 * Audit entries are stored separately from domain events.
 */
class AuditService
{
    public function __construct(
        private TenantContext $tenantContext,
        private ?Request $request = null,
    ) {
    }

    /**
     * Create an audit entry.
     *
     * @param array<string, mixed>|null $oldValues
     * @param array<string, mixed>|null $newValues
     *
     * @return array<string, mixed> The audit entry data
     */
    public function createEntry(
        string $auditableType,
        string $auditableId,
        string $action,
        ?string $userId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
    ): array {
        return [
            'tenant_id' => $this->tenantContext->getCurrentTenantId(),
            'user_id' => $userId,
            'auditable_type' => $auditableType,
            'auditable_id' => $auditableId,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $this->getIpAddress(),
            'user_agent' => $this->getUserAgent(),
            'created_at' => now(),
        ];
    }

    /**
     * Get the current request IP address.
     */
    private function getIpAddress(): ?string
    {
        return $this->request?->ip();
    }

    /**
     * Get the current request user agent.
     */
    private function getUserAgent(): ?string
    {
        return $this->request?->userAgent();
    }

    /**
     * Filter sensitive fields from values.
     *
     * @param array<string, mixed> $values
     * @param array<string> $sensitiveFields
     *
     * @return array<string, mixed>
     */
    public function filterSensitiveFields(array $values, array $sensitiveFields = []): array
    {
        $defaultSensitive = ['password', 'password_hash', 'remember_token', 'api_token'];
        $allSensitive = array_merge($defaultSensitive, $sensitiveFields);

        return array_diff_key($values, array_flip($allSensitive));
    }

    /**
     * Compute the diff between old and new values.
     *
     * @param array<string, mixed> $oldValues
     * @param array<string, mixed> $newValues
     *
     * @return array{old: array<string, mixed>, new: array<string, mixed>}
     */
    public function computeDiff(array $oldValues, array $newValues): array
    {
        $changedKeys = [];

        foreach ($newValues as $key => $value) {
            if (! array_key_exists($key, $oldValues) || $oldValues[$key] !== $value) {
                $changedKeys[] = $key;
            }
        }

        return [
            'old' => array_intersect_key($oldValues, array_flip($changedKeys)),
            'new' => array_intersect_key($newValues, array_flip($changedKeys)),
        ];
    }
}
