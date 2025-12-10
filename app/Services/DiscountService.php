<?php

namespace App\Services;

use App\DTOs\Discount\DiscountDTO;
use App\Interfaces\DiscountServiceInterface;
use App\Models\Discount;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class DiscountService implements DiscountServiceInterface
{
    use HasShopAccess;

    /**
     * Get all discounts with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Discount::with('shop');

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

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('code', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('name', 'like', '%' . $filters['search'] . '%');
            });
        }
        
        // Also allow direct code search
        if (isset($filters['code'])) {
            $query->where('code', $filters['code']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get discount by ID
     *
     * @param string $id
     * @return Discount
     */
    public function getById(string $id): Discount
    {
        return Discount::with('shop')->findOrFail($id);
    }

    /**
     * Create new discount
     *
     * @param DiscountDTO $dto
     * @return Discount
     */
    public function create(DiscountDTO $dto): Discount
    {
        return Discount::create([
            'id' => (string) Str::uuid(),
            'shop_id' => $dto->shopId,
            'code' => $dto->code,
            'name' => $dto->name,
            'type' => $dto->type,
            'value' => $dto->value,
            'min_purchase' => $dto->minPurchase,
            'max_discount' => $dto->maxDiscount,
            'usage_limit' => $dto->usageLimit,
            'start_date' => $dto->startDate,
            'end_date' => $dto->endDate,
            'is_active' => $dto->isActive,
            'used_count' => 0,
        ]);
    }

    /**
     * Update discount
     *
     * @param string $id
     * @param DiscountDTO $dto
     * @return Discount
     */
    public function update(string $id, DiscountDTO $dto): Discount
    {
        $discount = Discount::findOrFail($id);
        
        $discount->update([
            'code' => $dto->code,
            'name' => $dto->name,
            'shop_id' => $dto->shopId,
            'type' => $dto->type,
            'value' => $dto->value,
            'min_purchase' => $dto->minPurchase,
            'max_discount' => $dto->maxDiscount,
            'usage_limit' => $dto->usageLimit,
            'start_date' => $dto->startDate,
            'end_date' => $dto->endDate,
            'is_active' => $dto->isActive,
        ]);

        return $discount->fresh(['shop']);
    }

    /**
     * Delete discount
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $discount = Discount::findOrFail($id);
        return $discount->delete();
    }
}

