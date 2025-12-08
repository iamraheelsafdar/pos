<?php

namespace App\DTOs\Discount;

class DiscountDTO
{
    public string $code;
    public string $name;
    public string $shopId;
    public string $type;
    public float $value;
    public ?float $minPurchase;
    public ?float $maxDiscount;
    public ?int $usageLimit;
    public ?string $startDate;
    public ?string $endDate;
    public bool $isActive;

    /**
     * @param string $code
     * @param string $name
     * @param string $shopId
     * @param string $type
     * @param float $value
     * @param bool $isActive
     * @param float|null $minPurchase
     * @param float|null $maxDiscount
     * @param int|null $usageLimit
     * @param string|null $startDate
     * @param string|null $endDate
     */
    public function __construct(
        string $code,
        string $name,
        string $shopId,
        string $type,
        float $value,
        bool $isActive = true,
        ?float $minPurchase = null,
        ?float $maxDiscount = null,
        ?int $usageLimit = null,
        ?string $startDate = null,
        ?string $endDate = null
    ) {
        $this->code = $code;
        $this->name = $name;
        $this->shopId = $shopId;
        $this->type = $type;
        $this->value = $value;
        $this->isActive = $isActive;
        $this->minPurchase = $minPurchase;
        $this->maxDiscount = $maxDiscount;
        $this->usageLimit = $usageLimit;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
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
            $data['code'],
            $data['name'],
            $data['shop_id'],
            $data['type'],
            $data['value'],
            $data['is_active'] ?? true,
            $data['min_purchase'] ?? null,
            $data['max_discount'] ?? null,
            $data['usage_limit'] ?? null,
            $data['start_date'] ?? null,
            $data['end_date'] ?? null
        );
    }
}

