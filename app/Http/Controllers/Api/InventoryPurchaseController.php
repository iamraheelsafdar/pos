<?php

namespace App\Http\Controllers\Api;

use App\DTOs\InventoryPurchase\InventoryPurchaseDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\InventoryPurchase\StoreInventoryPurchaseRequest;
use App\Http\Requests\InventoryPurchase\UpdateInventoryPurchaseRequest;
use App\Http\Resources\InventoryPurchaseResource;
use App\Interfaces\InventoryPurchaseServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryPurchaseController extends Controller
{
    protected InventoryPurchaseServiceInterface $purchaseService;

    /**
     * @param InventoryPurchaseServiceInterface $purchaseService
     */
    public function __construct(InventoryPurchaseServiceInterface $purchaseService)
    {
        $this->purchaseService = $purchaseService;
    }

    /**
     * Get all inventory purchases
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'supplier_id', 'inventory_item_id', 'date_from', 'date_to', 'per_page']);
        $purchases = $this->purchaseService->getAll($filters);

        return ResponseHelper::success(InventoryPurchaseResource::collection($purchases)->response()->getData(true));
    }

    /**
     * Get inventory purchase by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $purchase = $this->purchaseService->getById($id);
        return ResponseHelper::success(new InventoryPurchaseResource($purchase));
    }

    /**
     * Create new inventory purchase
     *
     * @param StoreInventoryPurchaseRequest $request
     * @return JsonResponse
     */
    public function store(StoreInventoryPurchaseRequest $request): JsonResponse
    {
        $dto = InventoryPurchaseDTO::fromRequest($request->validated());
        $purchase = $this->purchaseService->create($dto);

        return ResponseHelper::created(new InventoryPurchaseResource($purchase), 'Inventory purchase created successfully');
    }

    /**
     * Update inventory purchase
     *
     * @param UpdateInventoryPurchaseRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UpdateInventoryPurchaseRequest $request, string $id): JsonResponse
    {
        $dto = InventoryPurchaseDTO::fromRequest($request->validated());
        $purchase = $this->purchaseService->update($id, $dto);

        return ResponseHelper::success(new InventoryPurchaseResource($purchase), 'Inventory purchase updated successfully');
    }

    /**
     * Delete inventory purchase
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->purchaseService->delete($id);
        return ResponseHelper::success(null, 'Inventory purchase deleted successfully');
    }
}

