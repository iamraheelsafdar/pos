<?php

namespace App\Interfaces;

use App\DTOs\Shop\ShopDTO;
use App\Models\Shop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ShopServiceInterface
{
    /**
     * Get all shops with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get shop by ID
     *
     * @param string $id
     * @return Shop
     */
    public function getById(string $id): Shop;

    /**
     * Create new shop
     *
     * @param ShopDTO $dto
     * @return Shop
     */
    public function create(ShopDTO $dto): Shop;

    /**
     * Update shop
     *
     * @param string $id
     * @param ShopDTO $dto
     * @return Shop
     */
    public function update(string $id, ShopDTO $dto): Shop;

    /**
     * Delete shop
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

