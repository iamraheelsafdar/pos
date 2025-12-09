<?php

namespace App\Services;

use App\DTOs\InventoryPurchase\InventoryPurchaseDTO;
use App\Interfaces\InventoryPurchaseServiceInterface;
use App\Models\InventoryPurchase;
use App\Models\InventoryItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class InventoryPurchaseService implements InventoryPurchaseServiceInterface
{
    use HasShopAccess;

    /**
     * Get all inventory purchases with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = InventoryPurchase::with(['shop', 'inventoryItem', 'supplier']);

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
        }

        if (isset($filters['supplier_id'])) {
            $query->where('supplier_id', $filters['supplier_id']);
        }

        if (isset($filters['inventory_item_id'])) {
            $query->where('inventory_item_id', $filters['inventory_item_id']);
        }

        if (isset($filters['date_from'])) {
            $query->whereDate('purchase_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('purchase_date', '<=', $filters['date_to']);
        }

        return $query->orderBy('purchase_date', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get inventory purchase by ID
     *
     * @param string $id
     * @return InventoryPurchase
     */
    public function getById(string $id): InventoryPurchase
    {
        return InventoryPurchase::with(['shop', 'inventoryItem', 'supplier'])->findOrFail($id);
    }

    /**
     * Create new inventory purchase
     *
     * @param InventoryPurchaseDTO $dto
     * @return InventoryPurchase
     */
    public function create(InventoryPurchaseDTO $dto): InventoryPurchase
    {
        return DB::transaction(function () use ($dto) {
            $purchase = InventoryPurchase::create([
                'id' => (string) Str::uuid(),
                'shop_id' => $dto->shopId,
                'inventory_item_id' => $dto->inventoryItemId,
                'supplier_id' => $dto->supplierId,
                'quantity' => $dto->quantity,
                'price_per_unit' => $dto->pricePerUnit,
                'total_cost' => $dto->totalCost,
                'purchase_date' => $dto->purchaseDate,
            ]);

            // Update inventory item stock
            $inventoryItem = InventoryItem::findOrFail($dto->inventoryItemId);
            $inventoryItem->increment('stock', $dto->quantity);

            return $purchase->fresh(['shop', 'inventoryItem', 'supplier']);
        });
    }

    /**
     * Update inventory purchase
     *
     * @param string $id
     * @param InventoryPurchaseDTO $dto
     * @return InventoryPurchase
     */
    public function update(string $id, InventoryPurchaseDTO $dto): InventoryPurchase
    {
        return DB::transaction(function () use ($id, $dto) {
            $purchase = InventoryPurchase::findOrFail($id);
            $oldQuantity = $purchase->quantity;
            
            $purchase->update([
                'shop_id' => $dto->shopId,
                'inventory_item_id' => $dto->inventoryItemId,
                'supplier_id' => $dto->supplierId,
                'quantity' => $dto->quantity,
                'price_per_unit' => $dto->pricePerUnit,
                'total_cost' => $dto->totalCost,
                'purchase_date' => $dto->purchaseDate,
            ]);

            // Adjust inventory item stock
            $inventoryItem = InventoryItem::findOrFail($dto->inventoryItemId);
            $difference = $dto->quantity - $oldQuantity;
            if ($difference > 0) {
                $inventoryItem->increment('stock', $difference);
            } else {
                $inventoryItem->decrement('stock', abs($difference));
            }

            return $purchase->fresh(['shop', 'inventoryItem', 'supplier']);
        });
    }

    /**
     * Delete inventory purchase
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        return DB::transaction(function () use ($id) {
            $purchase = InventoryPurchase::findOrFail($id);
            $quantity = $purchase->quantity;
            $inventoryItemId = $purchase->inventory_item_id;
            
            $deleted = $purchase->delete();
            
            // Decrease inventory item stock
            if ($deleted) {
                $inventoryItem = InventoryItem::findOrFail($inventoryItemId);
                $inventoryItem->decrement('stock', $quantity);
            }
            
            return $deleted;
        });
    }
}

