<?php

namespace App\Interfaces;

use App\DTOs\InventoryUsage\InventoryUsageDTO;
use App\Models\InventoryUsage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface InventoryUsageServiceInterface
{
    /**
     * Get all inventory usage records with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get inventory usage by ID
     *
     * @param string $id
     * @return InventoryUsage
     */
    public function getById(string $id): InventoryUsage;

    /**
     * Create new inventory usage
     *
     * @param InventoryUsageDTO $dto
     * @return InventoryUsage
     */
    public function create(InventoryUsageDTO $dto): InventoryUsage;

    /**
     * Delete inventory usage
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

