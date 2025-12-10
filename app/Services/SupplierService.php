<?php

namespace App\Services;

use App\DTOs\Supplier\SupplierDTO;
use App\Interfaces\SupplierServiceInterface;
use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class SupplierService implements SupplierServiceInterface
{
    use HasShopAccess;

    /**
     * Get all suppliers with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Supplier::with('shop');

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('email', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('phone', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get supplier by ID
     *
     * @param string $id
     * @return Supplier
     */
    public function getById(string $id): Supplier
    {
        return Supplier::with('shop')->findOrFail($id);
    }

    /**
     * Create new supplier
     *
     * @param SupplierDTO $dto
     * @return Supplier
     */
    public function create(SupplierDTO $dto): Supplier
    {
        return Supplier::create([
            'id' => (string) Str::uuid(),
            'shop_id' => $dto->shopId,
            'name' => $dto->name,
            'contact_person' => $dto->contactPerson,
            'email' => $dto->email,
            'phone' => $dto->phone,
            'address' => $dto->address,
            'notes' => $dto->notes,
            'is_active' => $dto->isActive,
        ]);
    }

    /**
     * Update supplier
     *
     * @param string $id
     * @param SupplierDTO $dto
     * @return Supplier
     */
    public function update(string $id, SupplierDTO $dto): Supplier
    {
        $supplier = Supplier::findOrFail($id);
        
        $supplier->update([
            'name' => $dto->name,
            'shop_id' => $dto->shopId,
            'contact_person' => $dto->contactPerson,
            'email' => $dto->email,
            'phone' => $dto->phone,
            'address' => $dto->address,
            'notes' => $dto->notes,
            'is_active' => $dto->isActive,
        ]);

        return $supplier->fresh(['shop']);
    }

    /**
     * Delete supplier
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $supplier = Supplier::findOrFail($id);
        return $supplier->delete();
    }
}

