<?php

namespace App\Interfaces;

use App\DTOs\Discount\DiscountDTO;
use App\Models\Discount;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DiscountServiceInterface
{
    /**
     * Get all discounts with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get discount by ID
     *
     * @param string $id
     * @return Discount
     */
    public function getById(string $id): Discount;

    /**
     * Create new discount
     *
     * @param DiscountDTO $dto
     * @return Discount
     */
    public function create(DiscountDTO $dto): Discount;

    /**
     * Update discount
     *
     * @param string $id
     * @param DiscountDTO $dto
     * @return Discount
     */
    public function update(string $id, DiscountDTO $dto): Discount;

    /**
     * Delete discount
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

