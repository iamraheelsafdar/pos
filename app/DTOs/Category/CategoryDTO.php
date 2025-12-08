<?php

namespace App\DTOs\Category;

class CategoryDTO
{
    public string $name;
    public string $shopId;

    /**
     * @param string $name
     * @param string $shopId
     */
    public function __construct(string $name, string $shopId)
    {
        $this->name = $name;
        $this->shopId = $shopId;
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
            $data['shop_id']
        );
    }
}

