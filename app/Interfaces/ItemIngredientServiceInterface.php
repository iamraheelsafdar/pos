<?php

namespace App\Interfaces;

use App\DTOs\ItemIngredient\ItemIngredientDTO;
use App\Models\ItemIngredient;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ItemIngredientServiceInterface
{
    /**
     * Get all item ingredients with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get item ingredient by ID
     *
     * @param string $id
     * @return ItemIngredient
     */
    public function getById(string $id): ItemIngredient;

    /**
     * Create new item ingredient
     *
     * @param ItemIngredientDTO $dto
     * @return ItemIngredient
     */
    public function create(ItemIngredientDTO $dto): ItemIngredient;

    /**
     * Update item ingredient
     *
     * @param string $id
     * @param ItemIngredientDTO $dto
     * @return ItemIngredient
     */
    public function update(string $id, ItemIngredientDTO $dto): ItemIngredient;

    /**
     * Delete item ingredient
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

