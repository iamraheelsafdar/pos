<?php

namespace App\DTOs\Shop;

class ShopDTO
{
    public string $name;
    public ?string $logo;
    public ?string $address;
    public ?string $phone;
    public string $status;
    public string $organizerId;

    /**
     * @param string $name
     * @param string $organizerId
     * @param string $status
     * @param string|null $logo
     * @param string|null $address
     * @param string|null $phone
     */
    public function __construct(
        string $name,
        string $organizerId,
        string $status = 'active',
        ?string $logo = null,
        ?string $address = null,
        ?string $phone = null
    ) {
        $this->name = $name;
        $this->organizerId = $organizerId;
        $this->status = $status;
        $this->logo = $logo;
        $this->address = $address;
        $this->phone = $phone;
    }

    /**
     * Create DTO from request data
     *
     * @param array $data
     * @return self
     */
    public static function fromRequest(array $data): self
    {
        // organizer_id is required for create, optional for update (will be set from existing shop)
        if (!isset($data['organizer_id']) || empty($data['organizer_id'])) {
            throw new \InvalidArgumentException('organizer_id is required');
        }
        
        return new self(
            $data['name'],
            $data['organizer_id'],
            $data['status'] ?? 'active',
            $data['logo'] ?? null,
            $data['address'] ?? null,
            $data['phone'] ?? null
        );
    }
}

