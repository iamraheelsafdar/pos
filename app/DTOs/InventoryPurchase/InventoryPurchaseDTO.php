<?php

namespace App\DTOs\InventoryPurchase;

class InventoryPurchaseDTO
{
    public string $shopId;
    public string $inventoryItemId;
    public ?string $supplierId;
    public float $quantity;
    public float $pricePerUnit;
    public float $totalCost;
    public string $purchaseDate;

    /**
     * @param string $shopId
     * @param string $inventoryItemId
     * @param float $quantity
     * @param float $pricePerUnit
     * @param float $totalCost
     * @param string $purchaseDate
     * @param string|null $supplierId
     */
    public function __construct(
        string $shopId,
        string $inventoryItemId,
        float $quantity,
        float $pricePerUnit,
        float $totalCost,
        string $purchaseDate,
        ?string $supplierId = null
    ) {
        $this->shopId = $shopId;
        $this->inventoryItemId = $inventoryItemId;
        $this->supplierId = $supplierId;
        $this->quantity = $quantity;
        $this->pricePerUnit = $pricePerUnit;
        $this->totalCost = $totalCost;
        $this->purchaseDate = $purchaseDate;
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
            $data['shop_id'],
            $data['inventory_item_id'],
            (float) $data['quantity'],
            (float) $data['price_per_unit'],
            (float) $data['total_cost'],
            $data['purchase_date'],
            $data['supplier_id'] ?? null
        );
    }
}

