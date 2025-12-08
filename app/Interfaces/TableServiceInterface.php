<?php

namespace App\Interfaces;

use App\DTOs\Table\TableDTO;
use App\Models\Table;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TableServiceInterface
{
    /**
     * Get all tables with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get table by ID
     *
     * @param string $id
     * @return Table
     */
    public function getById(string $id): Table;

    /**
     * Create new table
     *
     * @param TableDTO $dto
     * @return Table
     */
    public function create(TableDTO $dto): Table;

    /**
     * Update table
     *
     * @param string $id
     * @param TableDTO $dto
     * @return Table
     */
    public function update(string $id, TableDTO $dto): Table;

    /**
     * Delete table
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

