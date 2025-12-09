<?php

namespace App\DTOs\Salary;

class SalaryDTO
{
    public string $staffId;
    public string $shopId;
    public string $month;
    public float $baseSalary;
    public ?float $bonus;
    public ?float $deduction;
    public float $paidAmount;
    public string $status;

    /**
     * @param string $staffId
     * @param string $shopId
     * @param string $month
     * @param float $baseSalary
     * @param float $paidAmount
     * @param string $status
     * @param float|null $bonus
     * @param float|null $deduction
     */
    public function __construct(
        string $staffId,
        string $shopId,
        string $month,
        float $baseSalary,
        float $paidAmount,
        string $status = 'pending',
        ?float $bonus = null,
        ?float $deduction = null
    ) {
        $this->staffId = $staffId;
        $this->shopId = $shopId;
        $this->month = $month;
        $this->baseSalary = $baseSalary;
        $this->bonus = $bonus;
        $this->deduction = $deduction;
        $this->paidAmount = $paidAmount;
        $this->status = $status;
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
            $data['staff_id'],
            $data['shop_id'],
            $data['month'],
            (float) $data['base_salary'],
            (float) $data['paid_amount'],
            $data['status'] ?? 'pending',
            isset($data['bonus']) ? (float) $data['bonus'] : null,
            isset($data['deduction']) ? (float) $data['deduction'] : null
        );
    }
}

