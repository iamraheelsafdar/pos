<?php

namespace App\Interfaces;

use App\DTOs\Staff\StaffDTO;
use App\Models\Staff;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface StaffServiceInterface
{
    /**
     * Get all staff with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get staff by ID
     *
     * @param string $id
     * @return Staff
     */
    public function getById(string $id): Staff;

    /**
     * Create new staff
     *
     * @param StaffDTO $dto
     * @return Staff
     */
    public function create(StaffDTO $dto): Staff;

    /**
     * Update staff
     *
     * @param string $id
     * @param StaffDTO $dto
     * @return Staff
     */
    public function update(string $id, StaffDTO $dto): Staff;

    /**
     * Delete staff
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

