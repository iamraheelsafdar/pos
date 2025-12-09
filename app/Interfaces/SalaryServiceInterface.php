<?php

namespace App\Interfaces;

use App\DTOs\Salary\SalaryDTO;
use App\Models\Salary;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface SalaryServiceInterface
{
    /**
     * Get all salaries with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get salary by ID
     *
     * @param string $id
     * @return Salary
     */
    public function getById(string $id): Salary;

    /**
     * Create new salary
     *
     * @param SalaryDTO $dto
     * @return Salary
     */
    public function create(SalaryDTO $dto): Salary;

    /**
     * Update salary
     *
     * @param string $id
     * @param SalaryDTO $dto
     * @return Salary
     */
    public function update(string $id, SalaryDTO $dto): Salary;

    /**
     * Delete salary
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

