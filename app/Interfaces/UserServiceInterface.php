<?php

namespace App\Interfaces;

use App\DTOs\User\UserDTO;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserServiceInterface
{
    /**
     * Get all users with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get user by ID
     *
     * @param string $id
     * @return User
     */
    public function getById(string $id): User;

    /**
     * Create new user
     *
     * @param UserDTO $dto
     * @return User
     */
    public function create(UserDTO $dto): User;

    /**
     * Update user
     *
     * @param string $id
     * @param UserDTO $dto
     * @return User
     */
    public function update(string $id, UserDTO $dto): User;

    /**
     * Delete user
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}

