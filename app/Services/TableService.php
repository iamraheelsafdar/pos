<?php

namespace App\Services;

use App\DTOs\Table\TableDTO;
use App\Interfaces\TableServiceInterface;
use App\Models\Table;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class TableService implements TableServiceInterface
{
    use HasShopAccess;

    /**
     * Get all tables with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Table::with('shop');

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get table by ID
     *
     * @param string $id
     * @return Table
     */
    public function getById(string $id): Table
    {
        return Table::with('shop')->findOrFail($id);
    }

    /**
     * Create new table
     *
     * @param TableDTO $dto
     * @return Table
     */
    public function create(TableDTO $dto): Table
    {
        return Table::create([
            'id' => (string) Str::uuid(),
            'shop_id' => $dto->shopId,
            'name' => $dto->name,
            'capacity' => $dto->capacity,
            'status' => $dto->status,
            'notes' => $dto->notes,
        ]);
    }

    /**
     * Update table
     *
     * @param string $id
     * @param TableDTO $dto
     * @return Table
     */
    public function update(string $id, TableDTO $dto): Table
    {
        $table = Table::findOrFail($id);
        
        $table->update([
            'name' => $dto->name,
            'shop_id' => $dto->shopId,
            'capacity' => $dto->capacity,
            'status' => $dto->status,
            'notes' => $dto->notes,
        ]);

        return $table->fresh(['shop']);
    }

    /**
     * Delete table
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $table = Table::findOrFail($id);
        return $table->delete();
    }
}

