<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShopSetting extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'shop_id',
        'currency',
        'tax_rate_cash',
        'tax_rate_card',
        'tax_rate_wallet',
        'tax_enabled',
        'shop_name',
        'shop_address',
        'shop_addresses',
        'shop_phone',
        'shop_phones',
        'shop_email',
        'receipt_footer_message',
    ];

    protected $casts = [
        'tax_rate_cash' => 'decimal:2',
        'tax_rate_card' => 'decimal:2',
        'tax_rate_wallet' => 'decimal:2',
        'tax_enabled' => 'boolean',
        'shop_addresses' => 'array',
        'shop_phones' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the shop that owns the settings
     *
     * @return BelongsTo
     */
    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    /**
     * Get tax rate for payment method
     *
     * @param string $paymentMethod
     * @return float
     */
    public function getTaxRate(string $paymentMethod): float
    {
        if (!$this->tax_enabled) {
            return 0;
        }

        return match($paymentMethod) {
            'cash' => (float) $this->tax_rate_cash,
            'card' => (float) $this->tax_rate_card,
            'wallet' => (float) $this->tax_rate_wallet,
            default => 0,
        };
    }
}
