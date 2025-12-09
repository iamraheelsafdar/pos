<?php

namespace App\Interfaces;

use App\DTOs\Payment\PaymentDTO;
use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PaymentServiceInterface
{
    /**
     * Get all payments with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get payment by ID
     *
     * @param string $id
     * @return Payment
     */
    public function getById(string $id): Payment;

    /**
     * Create new payment
     *
     * @param PaymentDTO $dto
     * @return Payment
     */
    public function create(PaymentDTO $dto): Payment;

    /**
     * Delete payment
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

