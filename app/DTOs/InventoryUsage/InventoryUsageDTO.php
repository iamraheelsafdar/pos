<?php

namespace App\DTOs\InventoryUsage;

class InventoryUsageDTO
{
    public string $shopId;
    public string $inventoryItemId;
    public string $usedFor;
    public float $quantity;
    public ?string $note;

    /**
     * @param string $shopId
     * @param string $inventoryItemId
     * @param string $usedFor
     * @param float $quantity
     * @param string|null $note
     */
    public function __construct(
        string $shopId,
        string $inventoryItemId,
        string $usedFor,
        float $quantity,
        ?string $note = null
    ) {
        $this->shopId = $shopId;
        $this->inventoryItemId = $inventoryItemId;
        $this->usedFor = $usedFor;
        $this->quantity = $quantity;
        $this->note = $note;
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
            $data['used_for'],
            (float) $data['quantity'],
            $data['note'] ?? null
        );
    }
}

