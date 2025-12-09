<?php

namespace App\Interfaces;

use App\Models\ActivityLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ActivityLogServiceInterface
{
    /**
     * Get all activity logs with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get activity log by ID
     *
     * @param string $id
     * @return ActivityLog
     */
    public function getById(string $id): ActivityLog;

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
    public function log(string $userId, ?string $shopId, string $action, string $ip, string $userAgent): ActivityLog;
}

