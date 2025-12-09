<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasShopAccess
{
    /**
     * Apply shop-based filtering based on user role
     *
     * @param Builder $query
     * @param \App\Models\User|null $user
     * @return Builder
     */
    public function applyShopFilter(Builder $query, ?\App\Models\User $user = null): Builder
    {
        if (!$user) {
            $user = auth()->user();
        }

        if (!$user) {
            return $query;
        }

        // Admin can see all shops' data
        if ($user->role && $user->role->name === 'admin') {
            return $query;
        }

        // Manager and Cashier can only see their shop's data
        if ($user->shop_id) {
            // For items, check both shop_id and item_shop pivot table
            $modelClass = get_class($query->getModel());
            if ($modelClass === \App\Models\Item::class) {
                return $query->where(function($q) use ($user) {
                    $q->where('shop_id', $user->shop_id)
                      ->orWhereHas('shops', function($q) use ($user) {
                          $q->where('shops.id', $user->shop_id);
                      });
                });
            }
            return $query->where('shop_id', $user->shop_id);
        }

        // If user has no shop_id, return empty results
        return $query->whereRaw('1 = 0');
    }

    /**
     * Get shop ID for current user (null for admin)
     *
     * @param \App\Models\User|null $user
     * @return string|null
     */
    public function getUserShopId(?\App\Models\User $user = null): ?string
    {
        if (!$user) {
            $user = auth()->user();
        }

        if (!$user) {
            return null;
        }

        // Admin can access all shops
        if ($user->role && $user->role->name === 'admin') {
            return null;
        }

        return $user->shop_id;
    }
}

