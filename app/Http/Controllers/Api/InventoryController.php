<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Inventory\InventoryItemDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\StoreInventoryItemRequest;
use App\Http\Resources\InventoryItemResource;
use App\Interfaces\InventoryServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    protected InventoryServiceInterface $inventoryService;

    /**
     * @param InventoryServiceInterface $inventoryService
     */
    public function __construct(InventoryServiceInterface $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Get all inventory items
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'low_stock', 'search', 'per_page']);
        $items = $this->inventoryService->getAll($filters);

        return ResponseHelper::success(InventoryItemResource::collection($items)->response()->getData(true));
    }

    /**
     * Get inventory item by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $item = $this->inventoryService->getById($id);
        return ResponseHelper::success(new InventoryItemResource($item));
    }

    /**
     * Create new inventory item
     *
     * @param StoreInventoryItemRequest $request
     * @return JsonResponse
     */
    public function store(StoreInventoryItemRequest $request): JsonResponse
    {
        $dto = InventoryItemDTO::fromRequest($request->validated());
        $item = $this->inventoryService->create($dto);

        return ResponseHelper::created(new InventoryItemResource($item), 'Inventory item created successfully');
    }

    /**
     * Update inventory item
     *
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'shop_id' => 'sometimes|required|uuid|exists:shops,id',
            'unit' => 'sometimes|required|string|max:50',
            'stock' => 'sometimes|required|numeric|min:0',
            'low_stock_alert' => 'nullable|numeric|min:0',
        ]);

        $dto = InventoryItemDTO::fromRequest($request->all());
        $item = $this->inventoryService->update($id, $dto);

        return ResponseHelper::success(new InventoryItemResource($item), 'Inventory item updated successfully');
    }

    /**
     * Delete inventory item
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->inventoryService->delete($id);
        return ResponseHelper::success(null, 'Inventory item deleted successfully');
    }

    /**
     * Adjust stock
     *
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function adjustStock(Request $request, string $id): JsonResponse
    {
        try {
            $request->validate([
                'quantity' => 'required|numeric|min:0',
                'type' => 'required|string|in:add,subtract,set',
                'reason' => 'nullable|string|max:50',
                'notes' => 'nullable|string',
            ]);

            $item = $this->inventoryService->adjustStock(
                $id,
                $request->quantity,
                $request->type,
                $request->reason,
                $request->notes
            );

            return ResponseHelper::success(new InventoryItemResource($item), 'Stock adjusted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage(), 400);
        }
    }
}

