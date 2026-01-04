<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Models\User;
use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Edit lock model.
 *
 * Manages soft locks for editing resources.
 * Locks expire after 5 minutes and can be extended.
 *
 * @property string $id
 * @property string $tenant_id
 * @property string $lockable_type
 * @property string $lockable_id
 * @property string $locked_by
 * @property \Carbon\Carbon $locked_at
 * @property \Carbon\Carbon $expires_at
 */
class EditLock extends Model
{
    /**
     * Default lock duration in minutes.
     */
    public const LOCK_DURATION_MINUTES = 5;

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(app(TenantScope::class));
    }

    /**
     * The table associated with the model.
     */
    protected $table = 'edit_locks';

    /**
     * Indicates if the IDs are auto-incrementing.
     */
    public $incrementing = false;

    /**
     * The data type of the primary key.
     */
    protected $keyType = 'string';

    /**
     * Indicates if the model should be timestamped.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'tenant_id',
        'lockable_type',
        'lockable_id',
        'locked_by',
        'locked_at',
        'expires_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'locked_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Get the lockable entity.
     *
     * @return MorphTo<Model, $this>
     */
    public function lockable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the user who holds the lock.
     *
     * @return BelongsTo<User, $this>
     */
    public function lockedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    /**
     * Check if the lock has expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Check if the lock is held by a specific user.
     */
    public function isHeldBy(User|string $user): bool
    {
        $userId = $user instanceof User ? $user->id : $user;

        return $this->locked_by === $userId && ! $this->isExpired();
    }

    /**
     * Extend the lock duration.
     */
    public function extend(): void
    {
        $this->expires_at = now()->addMinutes(self::LOCK_DURATION_MINUTES);
        $this->save();
    }

    /**
     * Scope a query to get active (non-expired) locks.
     *
     * @param \Illuminate\Database\Eloquent\Builder<EditLock> $query
     * @return \Illuminate\Database\Eloquent\Builder<EditLock>
     */
    public function scopeActive($query)
    {
        return $query->where('expires_at', '>', now());
    }

    /**
     * Scope a query to get expired locks.
     *
     * @param \Illuminate\Database\Eloquent\Builder<EditLock> $query
     * @return \Illuminate\Database\Eloquent\Builder<EditLock>
     */
    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }

    /**
     * Scope a query to find lock for a specific lockable.
     *
     * @param \Illuminate\Database\Eloquent\Builder<EditLock> $query
     * @return \Illuminate\Database\Eloquent\Builder<EditLock>
     */
    public function scopeForLockable($query, string $lockableType, string $lockableId)
    {
        return $query->where('lockable_type', $lockableType)
            ->where('lockable_id', $lockableId);
    }
}
