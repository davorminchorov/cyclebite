<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Models\User;
use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Cycle menu read model (Eloquent).
 *
 * This is a read-only projection of the CycleMenuAggregate state.
 * All writes go through the aggregate and event sourcing.
 *
 * @property string $id
 * @property string $tenant_id
 * @property string $name
 * @property string|null $description
 * @property int $cycle_length_days
 * @property string $status
 * @property string|null $starts_on
 * @property string $pause_behavior
 * @property string $created_by
 * @property string|null $approved_by
 * @property \Carbon\Carbon|null $published_at
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 */
class CycleMenu extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): CycleMenuFactory
    {
        return CycleMenuFactory::new();
    }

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
    protected $table = 'cycle_menus';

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
        'tenant_id',
        'name',
        'description',
        'cycle_length_days',
        'status',
        'starts_on',
        'pause_behavior',
        'created_by',
        'approved_by',
        'published_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cycle_length_days' => 'integer',
            'status' => MenuStatus::class,
            'starts_on' => 'date',
            'pause_behavior' => PauseBehavior::class,
            'published_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Get the menu days for this cycle menu.
     *
     * @return HasMany<MenuDay, $this>
     */
    public function menuDays(): HasMany
    {
        return $this->hasMany(MenuDay::class, 'cycle_menu_id')->orderBy('day_number');
    }

    /**
     * Get the user who created this menu.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who approved this menu.
     *
     * @return BelongsTo<User, $this>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Check if the menu is editable.
     */
    public function isEditable(): bool
    {
        return $this->status->isEditable();
    }

    /**
     * Check if the menu is active (published or paused).
     */
    public function isActive(): bool
    {
        return $this->status->isActive();
    }

    /**
     * Check if the menu is published.
     */
    public function isPublished(): bool
    {
        return $this->status === MenuStatus::Published;
    }

    /**
     * Check if the menu is pending review.
     */
    public function isPendingReview(): bool
    {
        return $this->status === MenuStatus::PendingReview;
    }

    /**
     * Scope a query to filter by status.
     *
     * @param \Illuminate\Database\Eloquent\Builder<CycleMenu> $query
     * @return \Illuminate\Database\Eloquent\Builder<CycleMenu>
     */
    public function scopeWithStatus($query, MenuStatus $status)
    {
        return $query->where('status', $status->value);
    }

    /**
     * Scope a query to get published menus.
     *
     * @param \Illuminate\Database\Eloquent\Builder<CycleMenu> $query
     * @return \Illuminate\Database\Eloquent\Builder<CycleMenu>
     */
    public function scopePublished($query)
    {
        return $query->where('status', MenuStatus::Published->value);
    }

    /**
     * Scope a query to get active menus (published or paused).
     *
     * @param \Illuminate\Database\Eloquent\Builder<CycleMenu> $query
     * @return \Illuminate\Database\Eloquent\Builder<CycleMenu>
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', [MenuStatus::Published->value, MenuStatus::Paused->value]);
    }

    /**
     * Scope a query to get menus pending review.
     *
     * @param \Illuminate\Database\Eloquent\Builder<CycleMenu> $query
     * @return \Illuminate\Database\Eloquent\Builder<CycleMenu>
     */
    public function scopePendingReview($query)
    {
        return $query->where('status', MenuStatus::PendingReview->value);
    }

    /**
     * Scope a query to get draft menus.
     *
     * @param \Illuminate\Database\Eloquent\Builder<CycleMenu> $query
     * @return \Illuminate\Database\Eloquent\Builder<CycleMenu>
     */
    public function scopeDraft($query)
    {
        return $query->where('status', MenuStatus::Draft->value);
    }
}
