<?php

namespace App\Interfaces;

use App\DTOs\Inventory\InventoryItemDTO;
use App\Models\InventoryItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface InventoryServiceInterface
{
    /**
     * Get all inventory items with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get inventory item by ID
     *
     * @param string $id
     * @return InventoryItem
     */
    public function getById(string $id): InventoryItem;

    /**
     * Create new inventory item
     *
     * @param InventoryItemDTO $dto
     * @return InventoryItem
     */
    public function create(InventoryItemDTO $dto): InventoryItem;

    /**
     * Update inventory item
     *
     * @param string $id
     * @param InventoryItemDTO $dto
     * @return InventoryItem
     */
    public function update(string $id, InventoryItemDTO $dto): InventoryItem;

    /**
     * Delete inventory item
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;

    /**
     * Adjust stock
     *
     * @param string $id
     * @param float $quantity
     * @param string $type
     * @param string|null $reason
     * @param string|null $notes
     * @return InventoryItem
     */
    public function adjustStock(string $id, float $quantity, string $type, ?string $reason = null, ?string $notes = null): InventoryItem;
}

