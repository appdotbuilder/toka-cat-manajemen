<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\RawMaterialTransaction
 *
 * @property int $id
 * @property int $raw_material_id
 * @property string $type
 * @property float $quantity
 * @property float|null $unit_price
 * @property float|null $total_price
 * @property int|null $supplier_id
 * @property string|null $notes
 * @property string $transaction_date
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\RawMaterial $rawMaterial
 * @property-read \App\Models\Supplier|null $supplier
 * @property-read \App\Models\User $user
 *
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction query()
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction whereRawMaterialId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction whereSupplierId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction whereTotalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction whereTransactionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction whereUnitPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction stockIn()
 * @method static \Illuminate\Database\Eloquent\Builder|RawMaterialTransaction stockOut()
 * @method static \Database\Factories\RawMaterialTransactionFactory factory($count = null, $state = [])
 *
 * @mixin \Eloquent
 */
class RawMaterialTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'raw_material_id',
        'type',
        'quantity',
        'unit_price',
        'total_price',
        'supplier_id',
        'notes',
        'transaction_date',
        'user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'transaction_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope a query to only include stock in transactions.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeStockIn($query)
    {
        return $query->where('type', 'in');
    }

    /**
     * Scope a query to only include stock out transactions.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeStockOut($query)
    {
        return $query->where('type', 'out');
    }

    /**
     * Get the raw material for this transaction.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }

    /**
     * Get the supplier for this transaction.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the user who made this transaction.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}