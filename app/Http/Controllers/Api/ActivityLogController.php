<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityLogResource;
use App\Interfaces\ActivityLogServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    protected ActivityLogServiceInterface $logService;

    /**
     * @param ActivityLogServiceInterface $logService
     */
    public function __construct(ActivityLogServiceInterface $logService)
    {
        $this->logService = $logService;
    }

    /**
     * Get all activity logs
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['user_id', 'shop_id', 'action', 'date_from', 'date_to', 'per_page']);
        $logs = $this->logService->getAll($filters);

        return ResponseHelper::success(ActivityLogResource::collection($logs)->response()->getData(true));
    }

    /**
     * Get activity log by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $log = $this->logService->getById($id);
        return ResponseHelper::success(new ActivityLogResource($log));
    }
}

