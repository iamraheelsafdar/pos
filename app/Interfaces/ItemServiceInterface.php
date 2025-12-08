<?php

namespace App\Interfaces;

use App\DTOs\Item\ItemDTO;
use App\Models\Item;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ItemServiceInterface
{
    /**
     * Get all items with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get item by ID
     *
     * @param string $id
     * @return Item
     */
    public function getById(string $id): Item;

    /**
     * Create new item
     *
     * @param ItemDTO $dto
     * @return Item
     */
    public function create(ItemDTO $dto): Item;

    /**
     * Update item
     *
     * @param string $id
     * @param ItemDTO $dto
     * @return Item
     */
    public function update(string $id, ItemDTO $dto): Item;

    /**
     * Delete item
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

