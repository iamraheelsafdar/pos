<?php

namespace App\DTOs\Receipt;

class ReceiptDTO
{
    public string $orderId;
    public string $shopId;
    public string $receiptNumber;
    public ?array $receiptData;
    public bool $isPrinted;

    /**
     * @param string $orderId
     * @param string $shopId
     * @param string $receiptNumber
     * @param array|null $receiptData
     * @param bool $isPrinted
     */
    public function __construct(
        string $orderId,
        string $shopId,
        string $receiptNumber,
        ?array $receiptData = null,
        bool $isPrinted = false
    ) {
        $this->orderId = $orderId;
        $this->shopId = $shopId;
        $this->receiptNumber = $receiptNumber;
        $this->receiptData = $receiptData;
        $this->isPrinted = $isPrinted;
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
            $data['order_id'],
            $data['shop_id'],
            $data['receipt_number'],
            $data['receipt_data'] ?? null,
            $data['is_printed'] ?? false
        );
    }
}

