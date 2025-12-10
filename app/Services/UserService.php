<?php

namespace App\Services;

use App\DTOs\User\UserDTO;
use App\Interfaces\UserServiceInterface;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class UserService implements UserServiceInterface
{
    use HasShopAccess;

    /**
     * Get all users with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = User::with(['role', 'shop']);

        // Admin can see all users, others can only see users from their shop
        $user = auth()->user();
        if ($user && $user->role && $user->role->name !== 'admin') {
            if ($user->shop_id) {
                $query->where('shop_id', $user->shop_id);
            } else {
                // If user has no shop_id, return empty results
                $query->whereRaw('1 = 0');
            }
        }

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
        }

        // Filter by role
        if (isset($filters['role_id'])) {
            $query->where('role_id', $filters['role_id']);
        }

        // Search
        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('email', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get user by ID
     *
     * @param string $id
     * @return User
     */
    public function getById(string $id): User
    {
        $user = User::with(['role', 'shop'])->findOrFail($id);
        
        // Check if non-admin user can access this user
        $currentUser = auth()->user();
        if ($currentUser && $currentUser->role && $currentUser->role->name !== 'admin') {
            if ($user->shop_id !== $currentUser->shop_id) {
                abort(403, 'Unauthorized access');
            }
        }
        
        return $user;
    }

    /**
     * Create new user
     *
     * @param UserDTO $dto
     * @return User
     */
    public function create(UserDTO $dto): User
    {
        // Only admin can create users
        $currentUser = auth()->user();
        if (!$currentUser || !$currentUser->role || $currentUser->role->name !== 'admin') {
            abort(403, 'Only admin can create users');
        }

        $user = User::create([
            'id' => (string) Str::uuid(),
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => Hash::make($dto->password),
            'role_id' => $dto->roleId,
            'shop_id' => $dto->shopId,
        ]);

        return $user->fresh(['role', 'shop']);
    }

    /**
     * Update user
     *
     * @param string $id
     * @param UserDTO $dto
     * @return User
     */
    public function update(string $id, UserDTO $dto): User
    {
        // Only admin can update users
        $currentUser = auth()->user();
        if (!$currentUser || !$currentUser->role || $currentUser->role->name !== 'admin') {
            abort(403, 'Only admin can update users');
        }

        $user = User::findOrFail($id);

        $updateData = [
            'name' => $dto->name,
            'email' => $dto->email,
            'role_id' => $dto->roleId,
            'shop_id' => $dto->shopId,
        ];

        // Only update password if provided
        if (!empty($dto->password)) {
            $updateData['password'] = Hash::make($dto->password);
        }

        $user->update($updateData);

        return $user->fresh(['role', 'shop']);
    }

    /**
     * Delete user
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        // Only admin can delete users
        $currentUser = auth()->user();
        if (!$currentUser || !$currentUser->role || $currentUser->role->name !== 'admin') {
            abort(403, 'Only admin can delete users');
        }

        // Prevent deleting yourself
        if ($id === $currentUser->id) {
            abort(403, 'You cannot delete your own account');
        }

        $user = User::findOrFail($id);
        return $user->delete();
    }
}

