<?php

namespace App\Interfaces;

use App\DTOs\InventoryPurchase\InventoryPurchaseDTO;
use App\Models\InventoryPurchase;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface InventoryPurchaseServiceInterface
{
    /**
     * Get all inventory purchases with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get inventory purchase by ID
     *
     * @param string $id
     * @return InventoryPurchase
     */
    public function getById(string $id): InventoryPurchase;

    /**
     * Create new inventory purchase
     *
     * @param InventoryPurchaseDTO $dto
     * @return InventoryPurchase
     */
    public function create(InventoryPurchaseDTO $dto): InventoryPurchase;

    /**
     * Update inventory purchase
     *
     * @param string $id
     * @param InventoryPurchaseDTO $dto
     * @return InventoryPurchase
     */
    public function update(string $id, InventoryPurchaseDTO $dto): InventoryPurchase;

    /**
     * Delete inventory purchase
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

