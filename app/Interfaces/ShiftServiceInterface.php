<?php

namespace App\Interfaces;

use App\DTOs\Shift\ShiftDTO;
use App\Models\Shift;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ShiftServiceInterface
{
    /**
     * Get all shifts with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get shift by ID
     *
     * @param string $id
     * @return Shift
     */
    public function getById(string $id): Shift;

    /**
     * Create new shift
     *
     * @param ShiftDTO $dto
     * @return Shift
     */
    public function create(ShiftDTO $dto): Shift;

    /**
     * Update shift
     *
     * @param string $id
     * @param ShiftDTO $dto
     * @return Shift
     */
    public function update(string $id, ShiftDTO $dto): Shift;

    /**
     * Close shift
     *
     * @param string $id
     * @param float $actualCash
     * @return Shift
     */
    public function close(string $id, float $actualCash): Shift;
}

