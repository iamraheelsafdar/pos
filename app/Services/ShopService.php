<?php

namespace App\Services;

use App\DTOs\Shop\ShopDTO;
use App\Interfaces\ShopServiceInterface;
use App\Models\Shop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ShopService implements ShopServiceInterface
{
    /**
     * Get all shops with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Shop::with('organizer');

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get shop by ID
     *
     * @param string $id
     * @return Shop
     */
    public function getById(string $id): Shop
    {
        return Shop::with('organizer')->findOrFail($id);
    }

    /**
     * Create new shop
     *
     * @param ShopDTO $dto
     * @return Shop
     */
    public function create(ShopDTO $dto): Shop
    {
        return Shop::create([
            'id' => (string) Str::uuid(),
            'organizer_id' => $dto->organizerId,
            'name' => $dto->name,
            'logo' => $dto->logo,
            'address' => $dto->address,
            'phone' => $dto->phone,
            'status' => $dto->status,
        ]);
    }

    /**
     * Update shop
     *
     * @param string $id
     * @param ShopDTO $dto
     * @return Shop
     */
    public function update(string $id, ShopDTO $dto): Shop
    {
        $shop = Shop::findOrFail($id);
        
        $shop->update([
            'name' => $dto->name,
            'organizer_id' => $dto->organizerId,
            'logo' => $dto->logo,
            'address' => $dto->address,
            'phone' => $dto->phone,
            'status' => $dto->status,
        ]);

        return $shop->fresh(['organizer']);
    }

    /**
     * Delete shop
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $shop = Shop::findOrFail($id);
        return $shop->delete();
    }
}

