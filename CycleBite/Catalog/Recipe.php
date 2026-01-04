<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Scopes\TenantScope;
use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

/**
 * Recipe read model (Eloquent).
 *
 * This is a read-only projection of the RecipeAggregate state.
 * All writes go through the aggregate and event sourcing.
 *
 * @property string $id
 * @property string $tenant_id
 * @property string $category_id
 * @property string $name
 * @property string|null $description
 * @property int $base_price_cents
 * @property string $currency
 * @property array<string>|null $allergens
 * @property array<string>|null $dietary_patterns
 * @property array|null $nutritional_data
 * @property string|null $original_image_path
 * @property array<string, string>|null $image_paths
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 */
class Recipe extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): RecipeFactory
    {
        return RecipeFactory::new();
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
    protected $table = 'recipes';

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
        'category_id',
        'name',
        'description',
        'base_price_cents',
        'currency',
        'allergens',
        'dietary_patterns',
        'nutritional_data',
        'original_image_path',
        'image_paths',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'base_price_cents' => 'integer',
            'allergens' => 'array',
            'dietary_patterns' => 'array',
            'nutritional_data' => 'array',
            'image_paths' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Get the category this recipe belongs to.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Get the modifier groups for this recipe.
     *
     * @return HasMany<ModifierGroup, $this>
     */
    public function modifierGroups(): HasMany
    {
        return $this->hasMany(ModifierGroup::class, 'recipe_id')->orderBy('sort_order');
    }

    /**
     * Get the base price as a Money value object.
     */
    public function getBasePrice(): Money
    {
        return Money::fromCents($this->base_price_cents, $this->currency);
    }

    /**
     * Check if the recipe has a specific allergen.
     */
    public function hasAllergen(string $allergen): bool
    {
        return in_array($allergen, $this->allergens ?? [], true);
    }

    /**
     * Check if the recipe matches a dietary pattern.
     */
    public function matchesDietaryPattern(string $pattern): bool
    {
        return in_array($pattern, $this->dietary_patterns ?? [], true);
    }

    /**
     * Get an image path for a specific size.
     */
    public function getImagePath(string $size = 'medium'): ?string
    {
        return $this->image_paths[$size] ?? $this->original_image_path;
    }

    /**
     * Get the indexable data array for the model (Meilisearch).
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'category_id' => $this->category_id,
            'name' => $this->name,
            'description' => $this->description,
            'base_price_cents' => $this->base_price_cents,
            'allergens' => $this->allergens ?? [],
            'dietary_patterns' => $this->dietary_patterns ?? [],
            'created_at' => $this->created_at?->timestamp,
            'updated_at' => $this->updated_at?->timestamp,
        ];
    }

    /**
     * Determine if the model should be searchable.
     */
    public function shouldBeSearchable(): bool
    {
        return ! $this->trashed();
    }

    /**
     * Get the name of the index associated with the model.
     */
    public function searchableAs(): string
    {
        return 'recipes';
    }

    /**
     * Scope a query to filter by category.
     *
     * @param \Illuminate\Database\Eloquent\Builder<Recipe> $query
     * @return \Illuminate\Database\Eloquent\Builder<Recipe>
     */
    public function scopeInCategory($query, string $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope a query to filter by allergen.
     *
     * @param \Illuminate\Database\Eloquent\Builder<Recipe> $query
     * @return \Illuminate\Database\Eloquent\Builder<Recipe>
     */
    public function scopeWithoutAllergen($query, string $allergen)
    {
        return $query->whereJsonDoesntContain('allergens', $allergen);
    }

    /**
     * Scope a query to filter by dietary pattern.
     *
     * @param \Illuminate\Database\Eloquent\Builder<Recipe> $query
     * @return \Illuminate\Database\Eloquent\Builder<Recipe>
     */
    public function scopeMatchingDiet($query, string $pattern)
    {
        return $query->whereJsonContains('dietary_patterns', $pattern);
    }

    /**
     * Scope a query to filter by price range.
     *
     * @param \Illuminate\Database\Eloquent\Builder<Recipe> $query
     * @return \Illuminate\Database\Eloquent\Builder<Recipe>
     */
    public function scopePriceRange($query, int $minCents, int $maxCents)
    {
        return $query->whereBetween('base_price_cents', [$minCents, $maxCents]);
    }
}
