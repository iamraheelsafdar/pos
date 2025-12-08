<?php

namespace App\Interfaces;

use App\DTOs\Category\CategoryDTO;
use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CategoryServiceInterface
{
    /**
     * Get all categories with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get category by ID
     *
     * @param string $id
     * @return Category
     */
    public function getById(string $id): Category;

    /**
     * Create new category
     *
     * @param CategoryDTO $dto
     * @return Category
     */
    public function create(CategoryDTO $dto): Category;

    /**
     * Update category
     *
     * @param string $id
     * @param CategoryDTO $dto
     * @return Category
     */
    public function update(string $id, CategoryDTO $dto): Category;

    /**
     * Delete category
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

