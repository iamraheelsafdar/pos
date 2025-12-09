<?php

namespace App\Interfaces;

use App\DTOs\Receipt\ReceiptDTO;
use App\Models\Receipt;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ReceiptServiceInterface
{
    /**
     * Get all receipts with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get receipt by ID
     *
     * @param string $id
     * @return Receipt
     */
    public function getById(string $id): Receipt;

    /**
     * Create new receipt
     *
     * @param ReceiptDTO $dto
     * @return Receipt
     */
    public function create(ReceiptDTO $dto): Receipt;

    /**
     * Mark receipt as printed
     *
     * @param string $id
     * @return Receipt
     */
    public function markAsPrinted(string $id): Receipt;
}

