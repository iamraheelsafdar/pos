<?php

namespace App\DTOs\Payment;

class PaymentDTO
{
    public string $orderId;
    public string $shopId;
    public float $amount;
    public string $paymentMethod;
    public string $paymentType;
    public ?string $referenceNumber;
    public ?string $notes;

    /**
     * @param string $orderId
     * @param string $shopId
     * @param float $amount
     * @param string $paymentMethod
     * @param string $paymentType
     * @param string|null $referenceNumber
     * @param string|null $notes
     */
    public function __construct(
        string $orderId,
        string $shopId,
        float $amount,
        string $paymentMethod,
        string $paymentType = 'payment',
        ?string $referenceNumber = null,
        ?string $notes = null
    ) {
        $this->orderId = $orderId;
        $this->shopId = $shopId;
        $this->amount = $amount;
        $this->paymentMethod = $paymentMethod;
        $this->paymentType = $paymentType;
        $this->referenceNumber = $referenceNumber;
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
            $data['order_id'],
            $data['shop_id'],
            (float) $data['amount'],
            $data['payment_method'],
            $data['payment_type'] ?? 'payment',
            $data['reference_number'] ?? null,
            $data['notes'] ?? null
        );
    }
}

