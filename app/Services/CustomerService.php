<?php

namespace App\Services;

use App\DTOs\Customer\CustomerDTO;
use App\Interfaces\CustomerServiceInterface;
use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class CustomerService implements CustomerServiceInterface
{
    use HasShopAccess;

    /**
     * Get all customers with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Customer::with('shop');

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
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
     * Get customer by ID
     *
     * @param string $id
     * @return Customer
     */
    public function getById(string $id): Customer
    {
        return Customer::with('shop')->findOrFail($id);
    }

    /**
     * Create new customer
     *
     * @param CustomerDTO $dto
     * @return Customer
     */
    public function create(CustomerDTO $dto): Customer
    {
        return Customer::create([
            'id' => (string) Str::uuid(),
            'shop_id' => $dto->shopId,
            'name' => $dto->name,
            'email' => $dto->email,
            'phone' => $dto->phone,
            'address' => $dto->address,
            'notes' => $dto->notes,
            'loyalty_points' => 0,
            'total_spent' => 0,
            'total_orders' => 0,
        ]);
    }

    /**
     * Update customer
     *
     * @param string $id
     * @param CustomerDTO $dto
     * @return Customer
     */
    public function update(string $id, CustomerDTO $dto): Customer
    {
        $customer = Customer::findOrFail($id);
        
        $customer->update([
            'name' => $dto->name,
            'shop_id' => $dto->shopId,
            'email' => $dto->email,
            'phone' => $dto->phone,
            'address' => $dto->address,
            'notes' => $dto->notes,
        ]);

        return $customer->fresh(['shop']);
    }

    /**
     * Delete customer
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $customer = Customer::findOrFail($id);
        return $customer->delete();
    }
}

