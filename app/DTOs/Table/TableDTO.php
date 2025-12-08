<?php

namespace App\DTOs\Table;

class TableDTO
{
    public string $name;
    public string $shopId;
    public int $capacity;
    public string $status;
    public ?string $notes;

    /**
     * @param string $name
     * @param string $shopId
     * @param int $capacity
     * @param string $status
     * @param string|null $notes
     */
    public function __construct(
        string $name,
        string $shopId,
        int $capacity,
        string $status = 'available',
        ?string $notes = null
    ) {
        $this->name = $name;
        $this->shopId = $shopId;
        $this->capacity = $capacity;
        $this->status = $status;
        $this->notes = $notes;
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
            $data['capacity'],
            $data['status'] ?? 'available',
            $data['notes'] ?? null
        );
    }
}

