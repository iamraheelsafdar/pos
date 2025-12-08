<?php

namespace App\DTOs\Shift;

class ShiftDTO
{
    public string $shopId;
    public string $cashierId;
    public string $date;
    public ?string $startTime;
    public ?string $endTime;
    public float $openingBalance;
    public ?float $closingBalance;
    public ?float $expectedCash;
    public ?float $actualCash;
    public ?string $notes;
    public string $status;

    /**
     * @param string $shopId
     * @param string $cashierId
     * @param string $date
     * @param float $openingBalance
     * @param string $status
     * @param string|null $startTime
     * @param string|null $endTime
     * @param float|null $closingBalance
     * @param float|null $expectedCash
     * @param float|null $actualCash
     * @param string|null $notes
     */
    public function __construct(
        string $shopId,
        string $cashierId,
        string $date,
        float $openingBalance,
        string $status = 'open',
        ?string $startTime = null,
        ?string $endTime = null,
        ?float $closingBalance = null,
        ?float $expectedCash = null,
        ?float $actualCash = null,
        ?string $notes = null
    ) {
        $this->shopId = $shopId;
        $this->cashierId = $cashierId;
        $this->date = $date;
        $this->openingBalance = $openingBalance;
        $this->status = $status;
        $this->startTime = $startTime;
        $this->endTime = $endTime;
        $this->closingBalance = $closingBalance;
        $this->expectedCash = $expectedCash;
        $this->actualCash = $actualCash;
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
            $data['shop_id'],
            $data['cashier_id'],
            $data['date'],
            $data['opening_balance'],
            $data['status'] ?? 'open',
            $data['start_time'] ?? null,
            $data['end_time'] ?? null,
            $data['closing_balance'] ?? null,
            $data['expected_cash'] ?? null,
            $data['actual_cash'] ?? null,
            $data['notes'] ?? null
        );
    }
}

