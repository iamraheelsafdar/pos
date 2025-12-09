<?php

namespace App\DTOs\Item;

class ItemDTO
{
    public string $name;
    public string $shopId; // Primary shop (for backward compatibility)
    public array $shopIds; // Multiple shops
    public string $categoryId;
    public ?string $description;
    public float $price;
    public ?float $cost;
    public bool $hasVariants;

    /**
     * @param string $name
     * @param string $shopId
     * @param string $categoryId
     * @param float $price
     * @param bool $hasVariants
     * @param string|null $description
     * @param float|null $cost
     * @param array $shopIds
     */
    public function __construct(
        string $name,
        string $shopId,
        string $categoryId,
        float $price,
        bool $hasVariants = false,
        ?string $description = null,
        ?float $cost = null,
        array $shopIds = []
    ) {
        $this->name = $name;
        $this->shopId = $shopId;
        $this->categoryId = $categoryId;
        $this->price = $price;
        $this->hasVariants = $hasVariants;
        $this->description = $description;
        $this->cost = $cost;
        // If shop_ids provided, use them; otherwise use shop_id as single shop
        $this->shopIds = !empty($shopIds) ? $shopIds : [$shopId];
    }

    /**
     * Create DTO from request data
     *
     * @param array $data
     * @return self
     */
    public static function fromRequest(array $data): self
    {
        $shopIds = [];
        if (isset($data['shop_ids']) && is_array($data['shop_ids'])) {
            $shopIds = array_filter($data['shop_ids']); // Remove empty values
        }
        
        // If shop_ids not provided, use shop_id
        if (empty($shopIds) && isset($data['shop_id'])) {
            $shopIds = [$data['shop_id']];
        }
        
        return new self(
            $data['name'],
            $data['shop_id'] ?? $shopIds[0] ?? '',
            $data['category_id'],
            $data['price'],
            $data['has_variants'] ?? false,
            $data['description'] ?? null,
            $data['cost'] ?? null,
            $shopIds
        );
    }
}

