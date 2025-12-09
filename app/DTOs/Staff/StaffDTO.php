<?php

namespace App\DTOs\Staff;

class StaffDTO
{
    public string $shopId;
    public string $name;
    public string $phone;
    public string $role;
    public string $salaryType;
    public float $salaryAmount;

    /**
     * @param string $shopId
     * @param string $name
     * @param string $phone
     * @param string $role
     * @param string $salaryType
     * @param float $salaryAmount
     */
    public function __construct(
        string $shopId,
        string $name,
        string $phone,
        string $role,
        string $salaryType,
        float $salaryAmount
    ) {
        $this->shopId = $shopId;
        $this->name = $name;
        $this->phone = $phone;
        $this->role = $role;
        $this->salaryType = $salaryType;
        $this->salaryAmount = $salaryAmount;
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
            $data['name'],
            $data['phone'],
            $data['role'],
            $data['salary_type'],
            (float) $data['salary_amount']
        );
    }
}

