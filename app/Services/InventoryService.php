<?php

namespace App\Services;

use App\DTOs\Inventory\InventoryItemDTO;
use App\Interfaces\InventoryServiceInterface;
use App\Models\InventoryItem;
use App\Models\StockAdjustment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class InventoryService implements InventoryServiceInterface
{
    use HasShopAccess;

    /**
     * Get all inventory items with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = InventoryItem::with('shop');

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
        }

        if (isset($filters['low_stock'])) {
            $query->whereRaw('stock <= low_stock_alert');
        }

        if (isset($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get inventory item by ID
     *
     * @param string $id
     * @return InventoryItem
     */
    public function getById(string $id): InventoryItem
    {
        return InventoryItem::with('shop')->findOrFail($id);
    }

    /**
     * Create new inventory item
     *
     * @param InventoryItemDTO $dto
     * @return InventoryItem
     */
    public function create(InventoryItemDTO $dto): InventoryItem
    {
        return InventoryItem::create([
            'id' => (string) Str::uuid(),
            'shop_id' => $dto->shopId,
            'name' => $dto->name,
            'unit' => $dto->unit,
            'stock' => $dto->stock,
            'low_stock_alert' => $dto->lowStockAlert,
        ]);
    }

    /**
     * Update inventory item
     *
     * @param string $id
     * @param InventoryItemDTO $dto
     * @return InventoryItem
     */
    public function update(string $id, InventoryItemDTO $dto): InventoryItem
    {
        $item = InventoryItem::findOrFail($id);
        
        $item->update([
            'name' => $dto->name,
            'shop_id' => $dto->shopId,
            'unit' => $dto->unit,
            'stock' => $dto->stock,
            'low_stock_alert' => $dto->lowStockAlert,
        ]);

        return $item->fresh(['shop']);
    }

    /**
     * Delete inventory item
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $item = InventoryItem::findOrFail($id);
        return $item->delete();
    }

    /**
     * Adjust stock
     *
     * @param string $id
     * @param float $quantity
     * @param string $type
     * @param string|null $reason
     * @param string|null $notes
     * @return InventoryItem
     */
    public function adjustStock(string $id, float $quantity, string $type, ?string $reason = null, ?string $notes = null): InventoryItem
    {
        return DB::transaction(function () use ($id, $quantity, $type, $reason, $notes) {
            $item = InventoryItem::findOrFail($id);
            
            $oldStock = $item->stock;
            if ($type === 'add') {
                $item->increment('stock', $quantity);
            } elseif ($type === 'subtract') {
                if ($item->stock < $quantity) {
                    throw new \Exception('Insufficient stock');
                }
                $item->decrement('stock', $quantity);
            } else {
                $item->update(['stock' => $quantity]);
            }

            StockAdjustment::create([
                'id' => (string) Str::uuid(),
                'shop_id' => $item->shop_id,
                'inventory_item_id' => $item->id,
                'adjusted_by' => auth()->id(),
                'type' => $type,
                'quantity' => $quantity,
                'previous_stock' => $oldStock,
                'new_stock' => $item->fresh()->stock,
                'reason' => $reason,
                'notes' => $notes,
            ]);

            return $item->fresh(['shop']);
        });
    }
}

