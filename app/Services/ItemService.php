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
        $query = Item::with(['shop', 'category', 'variants', 'shops']);

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        // Check both shop_id (primary) and item_shop pivot table
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $shopId = $filters['shop_id'];
                $query->where(function($q) use ($shopId) {
                    $q->where('shop_id', $shopId)
                      ->orWhereHas('shops', function($q) use ($shopId) {
                          $q->where('shops.id', $shopId);
                      });
                });
            }
        }

        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get item by ID
     *
     * @param string $id
     * @return Item
     */
    public function getById(string $id): Item
    {
        return Item::with(['shop', 'category', 'variants', 'shops'])->findOrFail($id);
    }

    /**
     * Create new item
     *
     * @param ItemDTO $dto
     * @return Item
     */
    public function create(ItemDTO $dto): Item
    {
        $item = Item::create([
            'id' => (string) Str::uuid(),
            'shop_id' => $dto->shopId, // Primary shop for backward compatibility
            'category_id' => $dto->categoryId,
            'name' => $dto->name,
            'description' => $dto->description,
            'price' => $dto->price,
            'cost' => $dto->cost,
            'has_variants' => $dto->hasVariants,
        ]);
        
        // Sync shops (many-to-many relationship)
        if (!empty($dto->shopIds)) {
            $item->shops()->sync($dto->shopIds);
        }
        
        return $item->load(['shop', 'category', 'variants', 'shops']);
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
            'shop_id' => $dto->shopId, // Primary shop for backward compatibility
            'category_id' => $dto->categoryId,
            'description' => $dto->description,
            'price' => $dto->price,
            'cost' => $dto->cost,
            'has_variants' => $dto->hasVariants,
        ]);
        
        // Sync shops (many-to-many relationship)
        if (!empty($dto->shopIds)) {
            $item->shops()->sync($dto->shopIds);
        }

        return $item->fresh(['shop', 'category', 'variants', 'shops']);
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

