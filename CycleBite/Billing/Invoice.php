<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use App\Scopes\TenantScope;
use CycleBite\CustomerManagement\Customer;
use CycleBite\Ordering\Order;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Invoice read model (Eloquent).
 *
 * This is a read-only projection of the InvoiceAggregate state.
 * All writes go through the aggregate and event sourcing.
 *
 * @property string $id
 * @property string $tenant_id
 * @property string $order_id
 * @property string $customer_id
 * @property string $invoice_number
 * @property array $line_items
 * @property int $subtotal_cents
 * @property int $total_cents
 * @property string $currency
 * @property string $status
 * @property string $due_date
 * @property int $paid_amount_cents
 * @property \Carbon\Carbon|null $sent_at
 * @property \Carbon\Carbon|null $paid_at
 * @property \Carbon\Carbon|null $cancelled_at
 * @property string|null $cancellation_reason
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 */
class Invoice extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): InvoiceFactory
    {
        return InvoiceFactory::new();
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
    protected $table = 'invoices';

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
        'order_id',
        'customer_id',
        'invoice_number',
        'line_items',
        'subtotal_cents',
        'total_cents',
        'currency',
        'status',
        'due_date',
        'paid_amount_cents',
        'sent_at',
        'paid_at',
        'cancelled_at',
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
            'line_items' => 'array',
            'subtotal_cents' => 'integer',
            'total_cents' => 'integer',
            'paid_amount_cents' => 'integer',
            'status' => InvoiceStatus::class,
            'due_date' => 'date',
            'sent_at' => 'datetime',
            'paid_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Get the customer for this invoice.
     *
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Get the order for this invoice.
     *
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Get the payments for this invoice.
     *
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'invoice_id');
    }

    /**
     * Check if the invoice is paid.
     */
    public function isPaid(): bool
    {
        return $this->status === InvoiceStatus::Paid;
    }

    /**
     * Check if the invoice is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->status === InvoiceStatus::Overdue;
    }

    /**
     * Check if the invoice is outstanding (unpaid and not cancelled).
     */
    public function isOutstanding(): bool
    {
        return $this->status->isOutstanding();
    }

    /**
     * Get the remaining balance in cents.
     */
    public function getRemainingBalanceCentsAttribute(): int
    {
        return $this->total_cents - $this->paid_amount_cents;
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
     * Get the paid amount in dollars.
     */
    public function getPaidAmountAttribute(): float
    {
        return $this->paid_amount_cents / 100;
    }

    /**
     * Get the remaining balance in dollars.
     */
    public function getRemainingBalanceAttribute(): float
    {
        return $this->remaining_balance_cents / 100;
    }

    /**
     * Scope a query to filter by status.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Invoice>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Invoice>
     */
    public function scopeWithStatus($query, InvoiceStatus $status)
    {
        return $query->where('status', $status->value);
    }

    /**
     * Scope a query to filter outstanding invoices.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Invoice>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Invoice>
     */
    public function scopeOutstanding($query)
    {
        return $query->whereIn('status', [
            InvoiceStatus::Draft->value,
            InvoiceStatus::Sent->value,
            InvoiceStatus::Overdue->value,
        ]);
    }

    /**
     * Scope a query to filter overdue invoices.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Invoice>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Invoice>
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', InvoiceStatus::Overdue->value);
    }

    /**
     * Scope a query to filter by customer.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Invoice>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Invoice>
     */
    public function scopeForCustomer($query, string $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    /**
     * Scope a query to filter invoices due before a date.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Invoice>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Invoice>
     */
    public function scopeDueBefore($query, string $date)
    {
        return $query->where('due_date', '<', $date);
    }
}
