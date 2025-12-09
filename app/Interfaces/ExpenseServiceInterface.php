<?php

namespace App\Interfaces;

use App\DTOs\Expense\ExpenseDTO;
use App\Models\Expense;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ExpenseServiceInterface
{
    /**
     * Get all expenses with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get expense by ID
     *
     * @param string $id
     * @return Expense
     */
    public function getById(string $id): Expense;

    /**
     * Create new expense
     *
     * @param ExpenseDTO $dto
     * @return Expense
     */
    public function create(ExpenseDTO $dto): Expense;

    /**
     * Update expense
     *
     * @param string $id
     * @param ExpenseDTO $dto
     * @return Expense
     */
    public function update(string $id, ExpenseDTO $dto): Expense;

    /**
     * Delete expense
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

