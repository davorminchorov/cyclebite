<?php

declare(strict_types=1);

namespace CycleBite\Tenant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Tenant read model (Eloquent).
 *
 * This is a read-only projection of the TenantAggregate state.
 * All writes go through the aggregate and event sourcing.
 *
 * @property string $id
 * @property string $name
 * @property string $timezone
 * @property string $locale
 * @property array|null $settings
 * @property string $billing_status
 * @property \Carbon\Carbon|null $onboarding_completed_at
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 */
class Tenant extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): TenantFactory
    {
        return TenantFactory::new();
    }

    /**
     * The table associated with the model.
     */
    protected $table = 'tenants';

    /**
     * Indicates if the IDs are auto-incrementing.
     */
    public $incrementing = false;

    /**
     * The data type of the primary key.
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'name',
        'timezone',
        'locale',
        'settings',
        'billing_status',
        'onboarding_completed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'settings' => 'array',
            'onboarding_completed_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Check if the tenant is active (not archived).
     */
    public function isActive(): bool
    {
        return $this->deleted_at === null;
    }

    /**
     * Check if the tenant is archived.
     */
    public function isArchived(): bool
    {
        return $this->deleted_at !== null;
    }

    /**
     * Get a specific setting value.
     */
    public function getSetting(string $key, mixed $default = null): mixed
    {
        return data_get($this->settings, $key, $default);
    }

    /**
     * Get the order window rules.
     *
     * @return array{cutoff_hours_before: int, timezone: string}
     */
    public function getOrderWindowRules(): array
    {
        return $this->getSetting('order_window', [
            'cutoff_hours_before' => 24,
            'timezone' => $this->timezone,
        ]);
    }

    /**
     * Check if the tenant has completed onboarding.
     */
    public function hasCompletedOnboarding(): bool
    {
        return $this->onboarding_completed_at !== null;
    }

    /**
     * Check if the tenant needs to complete onboarding.
     */
    public function needsOnboarding(): bool
    {
        return $this->onboarding_completed_at === null;
    }
}
