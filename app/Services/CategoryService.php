<?php

namespace App\Services;

use App\DTOs\Category\CategoryDTO;
use App\Interfaces\CategoryServiceInterface;
use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class CategoryService implements CategoryServiceInterface
{
    use HasShopAccess;

    /**
     * Get all categories with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Category::with('shop')->withCount('items');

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
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get category by ID
     *
     * @param string $id
     * @return Category
     */
    public function getById(string $id): Category
    {
        return Category::with('shop')->withCount('items')->findOrFail($id);
    }

    /**
     * Create new category
     *
     * @param CategoryDTO $dto
     * @return Category
     */
    public function create(CategoryDTO $dto): Category
    {
        return Category::create([
            'id' => (string) Str::uuid(),
            'shop_id' => $dto->shopId,
            'name' => $dto->name,
        ]);
    }

    /**
     * Update category
     *
     * @param string $id
     * @param CategoryDTO $dto
     * @return Category
     */
    public function update(string $id, CategoryDTO $dto): Category
    {
        $category = Category::findOrFail($id);
        
        $category->update([
            'name' => $dto->name,
            'shop_id' => $dto->shopId,
        ]);

        return $category->fresh(['shop'])->loadCount('items');
    }

    /**
     * Delete category
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $category = Category::findOrFail($id);
        return $category->delete();
    }
}

