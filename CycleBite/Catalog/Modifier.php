<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modifier read model (Eloquent).
 *
 * This is a read-only projection of modifier state from RecipeAggregate.
 * All writes go through the aggregate and event sourcing.
 *
 * @property string $id
 * @property string $modifier_group_id
 * @property string $name
 * @property int $price_adjustment_cents
 * @property int $sort_order
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Modifier extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): ModifierFactory
    {
        return ModifierFactory::new();
    }

    /**
     * The table associated with the model.
     */
    protected $table = 'modifiers';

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
        'modifier_group_id',
        'name',
        'price_adjustment_cents',
        'sort_order',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_adjustment_cents' => 'integer',
            'sort_order' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the modifier group this modifier belongs to.
     *
     * @return BelongsTo<ModifierGroup, $this>
     */
    public function modifierGroup(): BelongsTo
    {
        return $this->belongsTo(ModifierGroup::class, 'modifier_group_id');
    }

    /**
     * Get the price adjustment as a Money value object.
     */
    public function getPriceAdjustment(string $currency = 'USD'): Money
    {
        return Money::fromCents($this->price_adjustment_cents, $currency);
    }

    /**
     * Check if this modifier adds cost.
     */
    public function hasExtraCost(): bool
    {
        return $this->price_adjustment_cents > 0;
    }

    /**
     * Check if this modifier reduces cost.
     */
    public function hasDiscount(): bool
    {
        return $this->price_adjustment_cents < 0;
    }

    /**
     * Scope a query to order by sort order.
     *
     * @param \Illuminate\Database\Eloquent\Builder<Modifier> $query
     * @return \Illuminate\Database\Eloquent\Builder<Modifier>
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
