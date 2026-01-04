<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use CycleBite\Catalog\Recipe;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Menu item read model (Eloquent).
 *
 * Represents a recipe assigned to a specific day and meal period.
 *
 * @property string $id
 * @property string $menu_day_id
 * @property string $meal_period_id
 * @property string $recipe_id
 * @property int $sort_order
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class MenuItem extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): MenuItemFactory
    {
        return MenuItemFactory::new();
    }

    /**
     * The table associated with the model.
     */
    protected $table = 'menu_items';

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
        'menu_day_id',
        'meal_period_id',
        'recipe_id',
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
            'sort_order' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the menu day this item belongs to.
     *
     * @return BelongsTo<MenuDay, $this>
     */
    public function menuDay(): BelongsTo
    {
        return $this->belongsTo(MenuDay::class, 'menu_day_id');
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
     * Get the recipe for this item.
     *
     * @return BelongsTo<Recipe, $this>
     */
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class, 'recipe_id');
    }
}
