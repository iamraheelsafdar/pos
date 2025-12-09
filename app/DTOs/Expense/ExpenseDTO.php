<?php

namespace App\DTOs\Expense;

class ExpenseDTO
{
    public string $shopId;
    public string $category;
    public float $amount;
    public string $date;
    public ?string $note;

    /**
     * @param string $shopId
     * @param string $category
     * @param float $amount
     * @param string $date
     * @param string|null $note
     */
    public function __construct(
        string $shopId,
        string $category,
        float $amount,
        string $date,
        ?string $note = null
    ) {
        $this->shopId = $shopId;
        $this->category = $category;
        $this->amount = $amount;
        $this->date = $date;
        $this->note = $note;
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
            $data['category'],
            (float) $data['amount'],
            $data['date'],
            $data['note'] ?? null
        );
    }
}

