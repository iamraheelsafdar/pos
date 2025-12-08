<?php

namespace App\DTOs\Customer;

class CustomerDTO
{
    public string $name;
    public string $shopId;
    public ?string $email;
    public ?string $phone;
    public ?string $address;
    public ?string $notes;

    /**
     * @param string $name
     * @param string $shopId
     * @param string|null $email
     * @param string|null $phone
     * @param string|null $address
     * @param string|null $notes
     */
    public function __construct(
        string $name,
        string $shopId,
        ?string $email = null,
        ?string $phone = null,
        ?string $address = null,
        ?string $notes = null
    ) {
        $this->name = $name;
        $this->shopId = $shopId;
        $this->email = $email;
        $this->phone = $phone;
        $this->address = $address;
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
            $data['email'] ?? null,
            $data['phone'] ?? null,
            $data['address'] ?? null,
            $data['notes'] ?? null
        );
    }
}

