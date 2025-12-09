<?php

namespace App\Services;

use App\DTOs\Staff\StaffDTO;
use App\Interfaces\StaffServiceInterface;
use App\Models\Staff;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class StaffService implements StaffServiceInterface
{
    use HasShopAccess;

    /**
     * Get all staff with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Staff::with('shop');

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
        }

        if (isset($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (isset($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get staff by ID
     *
     * @param string $id
     * @return Staff
     */
    public function getById(string $id): Staff
    {
        return Staff::with(['shop', 'salaries'])->findOrFail($id);
    }

    /**
     * Create new staff
     *
     * @param StaffDTO $dto
     * @return Staff
     */
    public function create(StaffDTO $dto): Staff
    {
        return Staff::create([
            'id' => (string) Str::uuid(),
            'shop_id' => $dto->shopId,
            'name' => $dto->name,
            'phone' => $dto->phone,
            'role' => $dto->role,
            'salary_type' => $dto->salaryType,
            'salary_amount' => $dto->salaryAmount,
        ]);
    }

    /**
     * Update staff
     *
     * @param string $id
     * @param StaffDTO $dto
     * @return Staff
     */
    public function update(string $id, StaffDTO $dto): Staff
    {
        $staff = Staff::findOrFail($id);
        
        $staff->update([
            'shop_id' => $dto->shopId,
            'name' => $dto->name,
            'phone' => $dto->phone,
            'role' => $dto->role,
            'salary_type' => $dto->salaryType,
            'salary_amount' => $dto->salaryAmount,
        ]);

        return $staff->fresh(['shop']);
    }

    /**
     * Delete staff
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $staff = Staff::findOrFail($id);
        return $staff->delete();
    }
}

