<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Menu day read model (Eloquent).
 *
 * Represents a single day in a cycle menu.
 *
 * @property string $id
 * @property string $cycle_menu_id
 * @property int $day_number
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class MenuDay extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): MenuDayFactory
    {
        return MenuDayFactory::new();
    }

    /**
     * The table associated with the model.
     */
    protected $table = 'menu_days';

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
        'cycle_menu_id',
        'day_number',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'day_number' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the cycle menu this day belongs to.
     *
     * @return BelongsTo<CycleMenu, $this>
     */
    public function cycleMenu(): BelongsTo
    {
        return $this->belongsTo(CycleMenu::class, 'cycle_menu_id');
    }

    /**
     * Get the menu items for this day.
     *
     * @return HasMany<MenuItem, $this>
     */
    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'menu_day_id')->orderBy('sort_order');
    }

    /**
     * Get menu items for a specific meal period.
     *
     * @return HasMany<MenuItem, $this>
     */
    public function itemsForMealPeriod(string $mealPeriodId): HasMany
    {
        return $this->menuItems()->where('meal_period_id', $mealPeriodId);
    }
}
