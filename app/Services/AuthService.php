<?php

namespace App\Services;

use App\DTOs\Auth\LoginDTO;
use App\DTOs\Auth\RegisterDTO;
use App\Interfaces\AuthServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Str;

class AuthService implements AuthServiceInterface
{
    /**
     * Authenticate user and return token
     *
     * @param LoginDTO $dto
     * @return array
     */
    public function login(LoginDTO $dto): array
    {
        $user = User::where('email', $dto->email)->first();

        if (!$user || !Hash::check($dto->password, $user->password)) {
            throw new \Exception('Invalid credentials');
        }

        $token = JWTAuth::fromUser($user);

        return [
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60,
            'user' => $user->load(['role', 'shop']),
        ];
    }

    /**
     * Register new user
     *
     * @param RegisterDTO $dto
     * @return User
     */
    public function register(RegisterDTO $dto): User
    {
        $user = User::create([
            'id' => (string) Str::uuid(),
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => Hash::make($dto->password),
            'role_id' => $dto->roleId,
            'shop_id' => $dto->shopId,
        ]);

        return $user->load(['role', 'shop']);
    }

    /**
     * Logout user
     *
     * @param User $user
     * @return bool
     */
    public function logout(User $user): bool
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Refresh token
     *
     * @param User $user
     * @return array
     */
    public function refreshToken(User $user): array
    {
        $token = JWTAuth::refresh(JWTAuth::getToken());

        return [
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60,
        ];
    }
}

