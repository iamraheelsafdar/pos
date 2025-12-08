<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function purchases()
    {
        return $this->hasMany(InventoryPurchase::class);
    }

    public function usage()
    {
        return $this->hasMany(InventoryUsage::class);
    }

    public function itemIngredients()
    {
        return $this->hasMany(ItemIngredient::class);
    }

    public function stockAdjustments()
    {
        return $this->hasMany(StockAdjustment::class);
    }
}
