<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'shop_id',
        'name',
        'unit',
        'stock',
        'low_stock_alert',
    ];

    protected $casts = [
        'stock' => 'decimal:2',
        'low_stock_alert' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * @return BelongsTo
     */
    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    /**
     * @return HasMany
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(InventoryPurchase::class);
    }

    /**
     * @return HasMany
     */
    public function usage(): HasMany
    {
        return $this->hasMany(InventoryUsage::class);
    }

    /**
     * @return HasMany
     */
    public function itemIngredients(): HasMany
    {
        return $this->hasMany(ItemIngredient::class);
    }

    /**
     * @return HasMany
     */
    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class);
    }
}
