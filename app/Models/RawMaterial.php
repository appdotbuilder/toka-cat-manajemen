<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\RawMaterial
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property int $unit_id
 * @property float $current_stock
 * @property float $minimum_stock
 * @property float $purchase_price
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Unit $unit
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RawMaterialTransaction> $transactions
 *
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial query()
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial whereCurrentStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial whereMinimumStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial wherePurchasePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial whereUnitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial active()
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterial lowStock()
 * @method static \Database\Factories\RawMaterialFactory factory($count = null, $state = [])
 *
 * @mixin \Eloquent
 */
class RawMaterial extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'unit_id',
        'current_stock',
        'minimum_stock',
        'purchase_price',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'current_stock' => 'decimal:2',
        'minimum_stock' => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope a query to only include active raw materials.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include low stock raw materials.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLowStock($query)
    {
        return $query->whereRaw('current_stock <= minimum_stock');
    }

    /**
     * Get the unit for this raw material.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Get the transactions for this raw material.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(RawMaterialTransaction::class);
    }
}