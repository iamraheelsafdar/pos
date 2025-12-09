<?php

namespace App\DTOs\ItemVariant;

class ItemVariantDTO
{
    public string $itemId;
    public string $name;
    public ?float $price;
    public ?float $cost;

    /**
     * @param string $itemId
     * @param string $name
     * @param float|null $price
     * @param float|null $cost
     */
    public function __construct(
        string $itemId,
        string $name,
        ?float $price = null,
        ?float $cost = null
    ) {
        $this->itemId = $itemId;
        $this->name = $name;
        $this->price = $price;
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
            $data['item_id'],
            $data['name'],
            $data['price'] ?? null,
            $data['cost'] ?? null
        );
    }
}

