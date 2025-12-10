<?php

namespace App\Services;

use App\DTOs\ItemIngredient\ItemIngredientDTO;
use App\Interfaces\ItemIngredientServiceInterface;
use App\Models\ItemIngredient;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class ItemIngredientService implements ItemIngredientServiceInterface
{
    use HasShopAccess;

    /**
     * Get all item ingredients with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = ItemIngredient::with(['item.shop', 'inventoryItem.shop']);

        // Filter by shop through item relationship
        $user = auth()->user();
        if ($user && $user->role && $user->role->name !== 'admin' && $user->shop_id) {
            $query->whereHas('item', function($q) use ($user) {
                $q->where('shop_id', $user->shop_id);
            });
        }

        if (isset($filters['item_id'])) {
            $query->where('item_id', $filters['item_id']);
        }

        if (isset($filters['inventory_item_id'])) {
            $query->where('inventory_item_id', $filters['inventory_item_id']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get item ingredient by ID
     *
     * @param string $id
     * @return ItemIngredient
     */
    public function getById(string $id): ItemIngredient
    {
        return ItemIngredient::with(['item', 'inventoryItem'])->findOrFail($id);
    }

    /**
     * Create new item ingredient
     *
     * @param ItemIngredientDTO $dto
     * @return ItemIngredient
     */
    public function create(ItemIngredientDTO $dto): ItemIngredient
    {
        return ItemIngredient::create([
            'id' => (string) Str::uuid(),
            'item_id' => $dto->itemId,
            'inventory_item_id' => $dto->inventoryItemId,
            'quantity_used' => $dto->quantityUsed,
        ]);
    }

    /**
     * Update item ingredient
     *
     * @param string $id
     * @param ItemIngredientDTO $dto
     * @return ItemIngredient
     */
    public function update(string $id, ItemIngredientDTO $dto): ItemIngredient
    {
        $ingredient = ItemIngredient::findOrFail($id);
        
        $ingredient->update([
            'item_id' => $dto->itemId,
            'inventory_item_id' => $dto->inventoryItemId,
            'quantity_used' => $dto->quantityUsed,
        ]);

        return $ingredient->fresh(['item', 'inventoryItem']);
    }

    /**
     * Delete item ingredient
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $ingredient = ItemIngredient::findOrFail($id);
        return $ingredient->delete();
    }
}

