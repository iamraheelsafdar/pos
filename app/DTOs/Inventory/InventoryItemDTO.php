<?php

namespace App\DTOs\Inventory;

class InventoryItemDTO
{
    public string $name;
    public string $shopId;
    public string $unit;
    public float $stock;
    public ?float $lowStockAlert;

    /**
     * @param string $name
     * @param string $shopId
     * @param string $unit
     * @param float $stock
     * @param float|null $lowStockAlert
     */
    public function __construct(
        string $name,
        string $shopId,
        string $unit,
        float $stock,
        ?float $lowStockAlert = null
    ) {
        $this->name = $name;
        $this->shopId = $shopId;
        $this->unit = $unit;
        $this->stock = $stock;
        $this->lowStockAlert = $lowStockAlert;
    }

    /**
     * Create DTO from request data
     *
     * @param array $data
     * @return self
     */
    public static function fromRequest(array $data): self
    {
        return new self(
            $data['name'],
            $data['shop_id'],
            $data['unit'],
            $data['stock'],
            $data['low_stock_alert'] ?? null
        );
    }
}

