<?php

namespace App\DTOs\Order;

class OrderDTO
{
    public string $shopId;
    public string $cashierId;
    public string $type;
    public ?string $customerId;
    public ?string $tableId;
    public ?string $discountId;
    public ?float $flatDiscountAmount;
    public ?string $shiftId;
    public ?string $customerName;
    public ?string $customerPhone;
    public ?string $notes;
    public ?string $paymentMethod;
    public array $items;

    /**
     * @param string $shopId
     * @param string $cashierId
     * @param string $type
     * @param array $items
     * @param string|null $customerId
     * @param string|null $tableId
     * @param string|null $discountId
     * @param string|null $shiftId
     * @param string|null $customerName
     * @param string|null $customerPhone
     * @param string|null $notes
     * @param string|null $paymentMethod
     */
    public function __construct(
        string $shopId,
        string $cashierId,
        string $type,
        array $items,
        ?string $customerId = null,
        ?string $tableId = null,
        ?string $discountId = null,
        ?float $flatDiscountAmount = null,
        ?string $shiftId = null,
        ?string $customerName = null,
        ?string $customerPhone = null,
        ?string $notes = null,
        ?string $paymentMethod = null
    ) {
        $this->shopId = $shopId;
        $this->cashierId = $cashierId;
        $this->type = $type;
        $this->items = $items;
        $this->customerId = $customerId;
        $this->tableId = $tableId;
        $this->discountId = $discountId;
        $this->flatDiscountAmount = $flatDiscountAmount;
        $this->shiftId = $shiftId;
        $this->customerName = $customerName;
        $this->customerPhone = $customerPhone;
        $this->notes = $notes;
        $this->paymentMethod = $paymentMethod;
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
            $data['type'],
            $data['items'] ?? [],
            $data['customer_id'] ?? null,
            $data['table_id'] ?? null,
            $data['discount_id'] ?? null,
            isset($data['flat_discount_amount']) ? (float) $data['flat_discount_amount'] : null,
            $data['shift_id'] ?? null,
            $data['customer_name'] ?? null,
            $data['customer_phone'] ?? null,
            $data['notes'] ?? null,
            $data['payment_method'] ?? 'cash'
        );
    }
}

