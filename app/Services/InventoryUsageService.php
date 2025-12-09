<?php

namespace App\Services;

use App\DTOs\InventoryUsage\InventoryUsageDTO;
use App\Interfaces\InventoryUsageServiceInterface;
use App\Models\InventoryUsage;
use App\Models\InventoryItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class InventoryUsageService implements InventoryUsageServiceInterface
{
    use HasShopAccess;

    /**
     * Get all inventory usage records with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = InventoryUsage::with(['shop', 'inventoryItem']);

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
        }

        if (isset($filters['inventory_item_id'])) {
            $query->where('inventory_item_id', $filters['inventory_item_id']);
        }

        if (isset($filters['used_for'])) {
            $query->where('used_for', $filters['used_for']);
        }

        if (isset($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get inventory usage by ID
     *
     * @param string $id
     * @return InventoryUsage
     */
    public function getById(string $id): InventoryUsage
    {
        return InventoryUsage::with(['shop', 'inventoryItem'])->findOrFail($id);
    }

    /**
     * Create new inventory usage
     *
     * @param InventoryUsageDTO $dto
     * @return InventoryUsage
     */
    public function create(InventoryUsageDTO $dto): InventoryUsage
    {
        return DB::transaction(function () use ($dto) {
            $usage = InventoryUsage::create([
                'id' => (string) Str::uuid(),
                'shop_id' => $dto->shopId,
                'inventory_item_id' => $dto->inventoryItemId,
                'used_for' => $dto->usedFor,
                'quantity' => $dto->quantity,
                'note' => $dto->note,
            ]);

            // Decrease inventory item stock
            $inventoryItem = InventoryItem::findOrFail($dto->inventoryItemId);
            if ($inventoryItem->stock < $dto->quantity) {
                throw new \Exception('Insufficient stock');
            }
            $inventoryItem->decrement('stock', $dto->quantity);

            return $usage->fresh(['shop', 'inventoryItem']);
        });
    }

    /**
     * Delete inventory usage
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        return DB::transaction(function () use ($id) {
            $usage = InventoryUsage::findOrFail($id);
            $quantity = $usage->quantity;
            $inventoryItemId = $usage->inventory_item_id;
            
            $deleted = $usage->delete();
            
            // Increase inventory item stock back
            if ($deleted) {
                $inventoryItem = InventoryItem::findOrFail($inventoryItemId);
                $inventoryItem->increment('stock', $quantity);
            }
            
            return $deleted;
        });
    }
}

