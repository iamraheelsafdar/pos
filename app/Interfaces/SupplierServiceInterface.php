<?php

namespace App\Interfaces;

use App\DTOs\Supplier\SupplierDTO;
use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface SupplierServiceInterface
{
    /**
     * Get all suppliers with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get supplier by ID
     *
     * @param string $id
     * @return Supplier
     */
    public function getById(string $id): Supplier;

    /**
     * Create new supplier
     *
     * @param SupplierDTO $dto
     * @return Supplier
     */
    public function create(SupplierDTO $dto): Supplier;

    /**
     * Update supplier
     *
     * @param string $id
     * @param SupplierDTO $dto
     * @return Supplier
     */
    public function update(string $id, SupplierDTO $dto): Supplier;

    /**
     * Delete supplier
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

