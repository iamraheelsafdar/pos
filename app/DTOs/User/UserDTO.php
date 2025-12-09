<?php

namespace App\DTOs\User;

class UserDTO
{
    public string $name;
    public string $email;
    public string $password;
    public string $roleId;
    public ?string $shopId;

    /**
     * @param string $name
     * @param string $email
     * @param string $password
     * @param string $roleId
     * @param string|null $shopId
     */
    public function __construct(
        string $name,
        string $email,
        string $password,
        string $roleId,
        ?string $shopId = null
    ) {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->roleId = $roleId;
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
            $data['email'],
            $data['password'] ?? '',
            $data['role_id'],
            $data['shop_id'] ?? null
        );
    }
}

