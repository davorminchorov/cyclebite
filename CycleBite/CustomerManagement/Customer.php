<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Scout\Searchable;

/**
 * Customer read model (Eloquent).
 *
 * This is a read-only projection of the CustomerAggregate state.
 * All writes go through the aggregate and event sourcing.
 *
 * @property string $id
 * @property string $tenant_id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property string|null $address
 * @property string|null $notes
 * @property array<string>|null $tags
 * @property array<string>|null $allergens
 * @property array<string>|null $dietary_patterns
 * @property string|null $special_instructions
 * @property string|null $cycle_menu_id
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property string|null $password
 * @property \Carbon\Carbon|null $deleted_at
 */
class Customer extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use Searchable;
    use SoftDeletes;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): CustomerFactory
    {
        return CustomerFactory::new();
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
    protected $table = 'customers';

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
        'email',
        'password',
        'phone',
        'address',
        'notes',
        'tags',
        'allergens',
        'dietary_patterns',
        'special_instructions',
        'cycle_menu_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'allergens' => 'array',
            'dietary_patterns' => 'array',
            'password' => 'hashed',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Get the cycle menu this customer is subscribed to.
     *
     * @return BelongsTo<\CycleBite\MenuPlanning\CycleMenu, $this>
     */
    public function cycleMenu(): BelongsTo
    {
        return $this->belongsTo(\CycleBite\MenuPlanning\CycleMenu::class, 'cycle_menu_id');
    }

    /**
     * Check if the customer has a specific allergen.
     */
    public function hasAllergen(string $allergen): bool
    {
        return in_array(strtolower($allergen), $this->allergens ?? [], true);
    }

    /**
     * Check if the customer follows a specific dietary pattern.
     */
    public function followsDietaryPattern(string $pattern): bool
    {
        return in_array(strtolower($pattern), $this->dietary_patterns ?? [], true);
    }

    /**
     * Check if the customer has a specific tag.
     */
    public function hasTag(string $tag): bool
    {
        return in_array(strtolower($tag), $this->tags ?? [], true);
    }

    /**
     * Check if the customer has dietary restrictions.
     */
    public function hasDietaryRestrictions(): bool
    {
        return ! empty($this->allergens) || ! empty($this->dietary_patterns);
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
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'tags' => $this->tags ?? [],
            'allergens' => $this->allergens ?? [],
            'dietary_patterns' => $this->dietary_patterns ?? [],
            'created_at' => $this->created_at?->timestamp,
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
        return 'customers';
    }

    /**
     * Scope a query to filter by tag.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Customer>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Customer>
     */
    public function scopeWithTag($query, string $tag)
    {
        return $query->whereJsonContains('tags', strtolower($tag));
    }

    /**
     * Scope a query to filter by allergen.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Customer>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Customer>
     */
    public function scopeWithAllergen($query, string $allergen)
    {
        return $query->whereJsonContains('allergens', strtolower($allergen));
    }

    /**
     * Scope a query to filter by dietary pattern.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Customer>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Customer>
     */
    public function scopeWithDietaryPattern($query, string $pattern)
    {
        return $query->whereJsonContains('dietary_patterns', strtolower($pattern));
    }

    /**
     * Scope a query to filter customers with dietary restrictions.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Customer>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Customer>
     */
    public function scopeWithDietaryRestrictions($query)
    {
        return $query->where(function ($q) {
            $q->whereJsonLength('allergens', '>', 0)
                ->orWhereJsonLength('dietary_patterns', '>', 0);
        });
    }

    /**
     * Scope a query to filter by subscribed menu.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Customer>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Customer>
     */
    public function scopeSubscribedToMenu($query, string $cycleMenuId)
    {
        return $query->where('cycle_menu_id', $cycleMenuId);
    }
}
