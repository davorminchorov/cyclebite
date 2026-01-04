<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * ModifierGroup read model (Eloquent).
 *
 * This is a read-only projection of modifier group state from RecipeAggregate.
 * All writes go through the aggregate and event sourcing.
 *
 * @property string $id
 * @property string $recipe_id
 * @property string $name
 * @property bool $is_required
 * @property int $sort_order
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class ModifierGroup extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): ModifierGroupFactory
    {
        return ModifierGroupFactory::new();
    }

    /**
     * The table associated with the model.
     */
    protected $table = 'modifier_groups';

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
        'recipe_id',
        'name',
        'is_required',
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
            'is_required' => 'boolean',
            'sort_order' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the recipe this modifier group belongs to.
     *
     * @return BelongsTo<Recipe, $this>
     */
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class, 'recipe_id');
    }

    /**
     * Get the modifiers in this group.
     *
     * @return HasMany<Modifier, $this>
     */
    public function modifiers(): HasMany
    {
        return $this->hasMany(Modifier::class, 'modifier_group_id')->orderBy('sort_order');
    }

    /**
     * Scope a query to order by sort order.
     *
     * @param \Illuminate\Database\Eloquent\Builder<ModifierGroup> $query
     * @return \Illuminate\Database\Eloquent\Builder<ModifierGroup>
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Scope a query to only required groups.
     *
     * @param \Illuminate\Database\Eloquent\Builder<ModifierGroup> $query
     * @return \Illuminate\Database\Eloquent\Builder<ModifierGroup>
     */
    public function scopeRequired($query)
    {
        return $query->where('is_required', true);
    }
}
