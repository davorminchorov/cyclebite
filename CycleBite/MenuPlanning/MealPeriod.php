<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Meal period read model (Eloquent).
 *
 * Represents time-agnostic meal period labels (Breakfast, Lunch, Dinner, etc.)
 *
 * @property string $id
 * @property string $tenant_id
 * @property string $name
 * @property int $sort_order
 * @property array|null $translations
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 */
class MealPeriod extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): MealPeriodFactory
    {
        return MealPeriodFactory::new();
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
    protected $table = 'meal_periods';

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
        'sort_order',
        'translations',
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
            'translations' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Get menu items for this meal period.
     *
     * @return HasMany<MenuItem, $this>
     */
    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'meal_period_id');
    }

    /**
     * Get the translated name for a locale.
     */
    public function getNameForLocale(string $locale): string
    {
        return $this->translations[$locale] ?? $this->name;
    }
}
