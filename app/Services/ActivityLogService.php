<?php

namespace App\Services;

use App\Interfaces\ActivityLogServiceInterface;
use App\Models\ActivityLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class ActivityLogService implements ActivityLogServiceInterface
{
    use HasShopAccess;

    /**
     * Get all activity logs with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = ActivityLog::with(['user', 'shop']);

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
        }

        if (isset($filters['action'])) {
            $query->where('action', 'like', '%' . $filters['action'] . '%');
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
     * Get activity log by ID
     *
     * @param string $id
     * @return ActivityLog
     */
    public function getById(string $id): ActivityLog
    {
        return ActivityLog::with(['user', 'shop'])->findOrFail($id);
    }

    /**
     * Log an activity
     *
     * @param string $userId
     * @param string|null $shopId
     * @param string $action
     * @param string $ip
     * @param string $userAgent
     * @return ActivityLog
     */
    public function log(string $userId, ?string $shopId, string $action, string $ip, string $userAgent): ActivityLog
    {
        return ActivityLog::create([
            'id' => (string) Str::uuid(),
            'user_id' => $userId,
            'shop_id' => $shopId,
            'action' => $action,
            'ip' => $ip,
            'user_agent' => $userAgent,
        ]);
    }
}

