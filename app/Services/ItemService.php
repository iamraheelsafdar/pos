<?php

namespace App\Services;

use App\DTOs\Item\ItemDTO;
use App\Interfaces\ItemServiceInterface;
use App\Models\Item;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class ItemService implements ItemServiceInterface
{
    use HasShopAccess;

    /**
     * Get all items with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Item::with(['shop', 'category', 'variants']);

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
        }

        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get item by ID
     *
     * @param string $id
     * @return Item
     */
    public function getById(string $id): Item
    {
        return Item::with(['shop', 'category', 'variants'])->findOrFail($id);
    }

    /**
     * Create new item
     *
     * @param ItemDTO $dto
     * @return Item
     */
    public function create(ItemDTO $dto): Item
    {
        return Item::create([
            'id' => (string) Str::uuid(),
            'shop_id' => $dto->shopId,
            'category_id' => $dto->categoryId,
            'name' => $dto->name,
            'description' => $dto->description,
            'price' => $dto->price,
            'cost' => $dto->cost,
            'has_variants' => $dto->hasVariants,
        ]);
    }

    /**
     * Update item
     *
     * @param string $id
     * @param ItemDTO $dto
     * @return Item
     */
    public function update(string $id, ItemDTO $dto): Item
    {
        $item = Item::findOrFail($id);
        
        $item->update([
            'name' => $dto->name,
            'shop_id' => $dto->shopId,
            'category_id' => $dto->categoryId,
            'description' => $dto->description,
            'price' => $dto->price,
            'cost' => $dto->cost,
            'has_variants' => $dto->hasVariants,
        ]);

        return $item->fresh(['shop', 'category', 'variants']);
    }

    /**
     * Delete item
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $item = Item::findOrFail($id);
        return $item->delete();
    }
}

