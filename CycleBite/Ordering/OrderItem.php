<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use CycleBite\Catalog\Recipe;
use CycleBite\MenuPlanning\MealPeriod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Order item read model (Eloquent).
 *
 * @property string $id
 * @property string $order_id
 * @property string $recipe_id
 * @property int|null $meal_period_id
 * @property int $quantity
 * @property int $unit_price_cents
 * @property array<array{modifier_group_id: string, modifier_id: string, name: string, price_adjustment_cents: int}>|null $modifiers
 * @property int $modifier_adjustments_cents
 * @property int $line_total_cents
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class OrderItem extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): OrderItemFactory
    {
        return OrderItemFactory::new();
    }

    /**
     * The table associated with the model.
     */
    protected $table = 'order_items';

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
        'order_id',
        'recipe_id',
        'meal_period_id',
        'quantity',
        'unit_price_cents',
        'modifiers',
        'modifier_adjustments_cents',
        'line_total_cents',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price_cents' => 'integer',
            'modifiers' => 'array',
            'modifier_adjustments_cents' => 'integer',
            'line_total_cents' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the order this item belongs to.
     *
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Get the recipe for this item.
     *
     * @return BelongsTo<Recipe, $this>
     */
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class, 'recipe_id');
    }

    /**
     * Get the meal period for this item.
     *
     * @return BelongsTo<MealPeriod, $this>
     */
    public function mealPeriod(): BelongsTo
    {
        return $this->belongsTo(MealPeriod::class, 'meal_period_id');
    }

    /**
     * Get the unit price in dollars.
     */
    public function getUnitPriceAttribute(): float
    {
        return $this->unit_price_cents / 100;
    }

    /**
     * Get the modifier adjustments in dollars.
     */
    public function getModifierAdjustmentsAttribute(): float
    {
        return $this->modifier_adjustments_cents / 100;
    }

    /**
     * Get the line total in dollars.
     */
    public function getLineTotalAttribute(): float
    {
        return $this->line_total_cents / 100;
    }

    /**
     * Get the effective unit price including modifiers.
     */
    public function getEffectiveUnitPriceCents(): int
    {
        return $this->unit_price_cents + $this->modifier_adjustments_cents;
    }

    /**
     * Calculate the line total based on quantity and effective unit price.
     */
    public function calculateLineTotal(): int
    {
        return $this->getEffectiveUnitPriceCents() * $this->quantity;
    }
}
