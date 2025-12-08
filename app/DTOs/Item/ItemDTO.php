<?php

namespace App\DTOs\Item;

class ItemDTO
{
    public string $name;
    public string $shopId;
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
     */
    public function __construct(
        string $name,
        string $shopId,
        string $categoryId,
        float $price,
        bool $hasVariants = false,
        ?string $description = null,
        ?float $cost = null
    ) {
        $this->name = $name;
        $this->shopId = $shopId;
        $this->categoryId = $categoryId;
        $this->price = $price;
        $this->hasVariants = $hasVariants;
        $this->description = $description;
        $this->cost = $cost;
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
            $data['category_id'],
            $data['price'],
            $data['has_variants'] ?? false,
            $data['description'] ?? null,
            $data['cost'] ?? null
        );
    }
}

