<?php

namespace App\Interfaces;

use App\DTOs\Auth\LoginDTO;
use App\DTOs\Auth\RegisterDTO;
use App\Models\User;

interface AuthServiceInterface
{
    /**
     * Authenticate user and return token
     *
     * @param LoginDTO $dto
     * @return array
     */
    public function login(LoginDTO $dto): array;

    /**
     * Register new user
     *
     * @param RegisterDTO $dto
     * @return User
     */
    public function register(RegisterDTO $dto): User;

    /**
     * Logout user
     *
     * @param User $user
     * @return bool
     */
    public function logout(User $user): bool;

    /**
     * Refresh token
     *
     * @param User $user
     * @return array
     */
    public function refreshToken(User $user): array;
}

