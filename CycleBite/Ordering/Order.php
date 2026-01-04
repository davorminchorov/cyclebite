<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Scopes\TenantScope;
use CycleBite\CustomerManagement\Customer;
use CycleBite\MenuPlanning\CycleMenu;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Order read model (Eloquent).
 *
 * This is a read-only projection of the OrderAggregate state.
 * All writes go through the aggregate and event sourcing.
 *
 * @property string $id
 * @property string $tenant_id
 * @property string $customer_id
 * @property int|null $cycle_menu_id
 * @property string $order_date
 * @property string $status
 * @property int $subtotal_cents
 * @property int $total_cents
 * @property string|null $notes
 * @property string|null $change_request
 * @property string|null $change_request_status
 * @property \Carbon\Carbon|null $confirmed_at
 * @property \Carbon\Carbon|null $preparation_started_at
 * @property \Carbon\Carbon|null $ready_at
 * @property \Carbon\Carbon|null $delivered_at
 * @property \Carbon\Carbon|null $completed_at
 * @property \Carbon\Carbon|null $cancelled_at
 * @property string|null $cancelled_by
 * @property string|null $cancellation_reason
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 */
class Order extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): OrderFactory
    {
        return OrderFactory::new();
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
    protected $table = 'orders';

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
        'customer_id',
        'cycle_menu_id',
        'order_date',
        'status',
        'subtotal_cents',
        'total_cents',
        'notes',
        'change_request',
        'change_request_status',
        'confirmed_at',
        'preparation_started_at',
        'ready_at',
        'delivered_at',
        'completed_at',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'subtotal_cents' => 'integer',
            'total_cents' => 'integer',
            'status' => OrderStatus::class,
            'change_request_status' => ChangeRequestStatus::class,
            'confirmed_at' => 'datetime',
            'preparation_started_at' => 'datetime',
            'ready_at' => 'datetime',
            'delivered_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Get the customer for this order.
     *
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Get the cycle menu for this order.
     *
     * @return BelongsTo<CycleMenu, $this>
     */
    public function cycleMenu(): BelongsTo
    {
        return $this->belongsTo(CycleMenu::class, 'cycle_menu_id');
    }

    /**
     * Get the order items.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    /**
     * Check if the order is in an active (non-terminal) state.
     */
    public function isActive(): bool
    {
        return $this->status->isActive();
    }

    /**
     * Check if the order can be modified.
     */
    public function isModifiable(): bool
    {
        return $this->status->isModifiable();
    }

    /**
     * Check if the order can be cancelled.
     */
    public function isCancellable(): bool
    {
        return $this->status->isCancellable();
    }

    /**
     * Check if there is a pending change request.
     */
    public function hasPendingChangeRequest(): bool
    {
        return $this->change_request_status === ChangeRequestStatus::Pending;
    }

    /**
     * Get the subtotal in dollars.
     */
    public function getSubtotalAttribute(): float
    {
        return $this->subtotal_cents / 100;
    }

    /**
     * Get the total in dollars.
     */
    public function getTotalAttribute(): float
    {
        return $this->total_cents / 100;
    }

    /**
     * Scope a query to filter by status.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Order>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Order>
     */
    public function scopeWithStatus($query, OrderStatus $status)
    {
        return $query->where('status', $status->value);
    }

    /**
     * Scope a query to filter active (non-terminal) orders.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Order>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Order>
     */
    public function scopeActive($query)
    {
        return $query->whereNotIn('status', [
            OrderStatus::Completed->value,
            OrderStatus::Cancelled->value,
        ]);
    }

    /**
     * Scope a query to filter by customer.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Order>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Order>
     */
    public function scopeForCustomer($query, string $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    /**
     * Scope a query to filter by order date.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Order>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Order>
     */
    public function scopeForDate($query, string $date)
    {
        return $query->whereDate('order_date', $date);
    }

    /**
     * Scope a query to filter orders with pending change requests.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Order>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Order>
     */
    public function scopeWithPendingChangeRequest($query)
    {
        return $query->where('change_request_status', ChangeRequestStatus::Pending->value);
    }
}
