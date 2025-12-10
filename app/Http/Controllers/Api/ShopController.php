<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Shop\ShopDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\StoreShopRequest;
use App\Http\Requests\Shop\UpdateShopRequest;
use App\Http\Resources\ShopResource;
use App\Interfaces\ShopServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    protected ShopServiceInterface $shopService;

    /**
     * @param ShopServiceInterface $shopService
     */
    public function __construct(ShopServiceInterface $shopService)
    {
        $this->shopService = $shopService;
    }

    /**
     * Get all shops
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'search', 'per_page']);
        $shops = $this->shopService->getAll($filters);

        return ResponseHelper::success(ShopResource::collection($shops)->response()->getData(true));
    }

    /**
     * Get shop by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $shop = $this->shopService->getById($id);
        return ResponseHelper::success(new ShopResource($shop));
    }

    /**
     * Create new shop
     *
     * @param StoreShopRequest $request
     * @return JsonResponse
     */
    public function store(StoreShopRequest $request): JsonResponse
    {
        $dto = ShopDTO::fromRequest($request->validated());
        $shop = $this->shopService->create($dto);

        return ResponseHelper::created(new ShopResource($shop), 'Shop created successfully');
    }

    /**
     * Update shop
     *
     * @param UpdateShopRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UpdateShopRequest $request, string $id): JsonResponse
    {
        $validated = $request->validated();

        // If organizer_id is not provided, get it from existing shop
        if (!isset($validated['organizer_id'])) {
            $existingShop = $this->shopService->getById($id);
            $validated['organizer_id'] = $existingShop->organizer_id;
        }

        $dto = ShopDTO::fromRequest($validated);
        $shop = $this->shopService->update($id, $dto);

        return ResponseHelper::success(new ShopResource($shop), 'Shop updated successfully');
    }

    /**
     * Delete shop
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->shopService->delete($id);
        return ResponseHelper::success(null, 'Shop deleted successfully');
    }
}

