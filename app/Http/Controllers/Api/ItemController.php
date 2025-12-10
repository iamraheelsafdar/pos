<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Item\ItemDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Item\StoreItemRequest;
use App\Http\Requests\Item\UpdateItemRequest;
use App\Http\Resources\ItemResource;
use App\Interfaces\ItemServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    protected ItemServiceInterface $itemService;

    /**
     * @param ItemServiceInterface $itemService
     */
    public function __construct(ItemServiceInterface $itemService)
    {
        $this->itemService = $itemService;
    }

    /**
     * Get all items
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'category_id', 'search', 'per_page']);
        $items = $this->itemService->getAll($filters);

        return ResponseHelper::success(ItemResource::collection($items)->response()->getData(true));
    }

    /**
     * Get item by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $item = $this->itemService->getById($id);
        return ResponseHelper::success(new ItemResource($item));
    }

    /**
     * Create new item
     *
     * @param StoreItemRequest $request
     * @return JsonResponse
     */
    public function store(StoreItemRequest $request): JsonResponse
    {
        $dto = ItemDTO::fromRequest($request->validated());
        $item = $this->itemService->create($dto);

        return ResponseHelper::created(new ItemResource($item), 'Item created successfully');
    }

    /**
     * Update item
     *
     * @param UpdateItemRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UpdateItemRequest $request, string $id): JsonResponse
    {
        $dto = ItemDTO::fromRequest($request->validated());
        $item = $this->itemService->update($id, $dto);

        return ResponseHelper::success(new ItemResource($item), 'Item updated successfully');
    }

    /**
     * Delete item
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->itemService->delete($id);
        return ResponseHelper::success(null, 'Item deleted successfully');
    }
}

