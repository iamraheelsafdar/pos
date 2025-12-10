<?php

namespace App\Http\Controllers\Api;

use App\DTOs\InventoryUsage\InventoryUsageDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\InventoryUsage\StoreInventoryUsageRequest;
use App\Http\Resources\InventoryUsageResource;
use App\Interfaces\InventoryUsageServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryUsageController extends Controller
{
    protected InventoryUsageServiceInterface $usageService;

    /**
     * @param InventoryUsageServiceInterface $usageService
     */
    public function __construct(InventoryUsageServiceInterface $usageService)
    {
        $this->usageService = $usageService;
    }

    /**
     * Get all inventory usage records
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'inventory_item_id', 'used_for', 'date_from', 'date_to', 'per_page']);
        $usage = $this->usageService->getAll($filters);

        return ResponseHelper::success(InventoryUsageResource::collection($usage)->response()->getData(true));
    }

    /**
     * Get inventory usage by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $usage = $this->usageService->getById($id);
        return ResponseHelper::success(new InventoryUsageResource($usage));
    }

    /**
     * Create new inventory usage
     *
     * @param StoreInventoryUsageRequest $request
     * @return JsonResponse
     */
    public function store(StoreInventoryUsageRequest $request): JsonResponse
    {
        $dto = InventoryUsageDTO::fromRequest($request->validated());
        $usage = $this->usageService->create($dto);

        return ResponseHelper::created(new InventoryUsageResource($usage), 'Inventory usage recorded successfully');
    }

    /**
     * Delete inventory usage
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->usageService->delete($id);
        return ResponseHelper::success(null, 'Inventory usage deleted successfully');
    }
}

