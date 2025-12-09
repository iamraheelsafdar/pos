<?php

namespace App\DTOs\ItemIngredient;

class ItemIngredientDTO
{
    public string $itemId;
    public string $inventoryItemId;
    public float $quantityUsed;

    /**
     * @param string $itemId
     * @param string $inventoryItemId
     * @param float $quantityUsed
     */
    public function __construct(
        string $itemId,
        string $inventoryItemId,
        float $quantityUsed
    ) {
        $this->itemId = $itemId;
        $this->inventoryItemId = $inventoryItemId;
        $this->quantityUsed = $quantityUsed;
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
            $data['item_id'],
            $data['inventory_item_id'],
            (float) $data['quantity_used']
        );
    }
}

