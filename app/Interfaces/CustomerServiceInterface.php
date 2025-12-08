<?php

namespace App\Interfaces;

use App\DTOs\Customer\CustomerDTO;
use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CustomerServiceInterface
{
    /**
     * Get all customers with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get customer by ID
     *
     * @param string $id
     * @return Customer
     */
    public function getById(string $id): Customer;

    /**
     * Create new customer
     *
     * @param CustomerDTO $dto
     * @return Customer
     */
    public function create(CustomerDTO $dto): Customer;

    /**
     * Update customer
     *
     * @param string $id
     * @param CustomerDTO $dto
     * @return Customer
     */
    public function update(string $id, CustomerDTO $dto): Customer;

    /**
     * Delete customer
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

