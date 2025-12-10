<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Discount\DiscountDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Discount\StoreDiscountRequest;
use App\Http\Resources\DiscountResource;
use App\Interfaces\DiscountServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    protected DiscountServiceInterface $discountService;

    /**
     * @param DiscountServiceInterface $discountService
     */
    public function __construct(DiscountServiceInterface $discountService)
    {
        $this->discountService = $discountService;
    }

    /**
     * Get all discounts
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'is_active', 'type', 'search', 'per_page']);

        // If searching by code, also search by code field
        if (isset($filters['search'])) {
            $code = strtoupper(trim($filters['search']));
            $filters['code'] = $code;
        }

        $discounts = $this->discountService->getAll($filters);

        return ResponseHelper::success(DiscountResource::collection($discounts)->response()->getData(true));
    }

    /**
     * Get discount by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $discount = $this->discountService->getById($id);
        return ResponseHelper::success(new DiscountResource($discount));
    }

    /**
     * Create new discount
     *
     * @param StoreDiscountRequest $request
     * @return JsonResponse
     */
    public function store(StoreDiscountRequest $request): JsonResponse
    {
        $dto = DiscountDTO::fromRequest($request->validated());
        $discount = $this->discountService->create($dto);

        return ResponseHelper::created(new DiscountResource($discount), 'Discount created successfully');
    }

    /**
     * Update discount
     *
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'code' => 'sometimes|required|string|max:50|unique:discounts,code,' . $id,
            'name' => 'sometimes|required|string|max:255',
            'shop_id' => 'sometimes|required|uuid|exists:shops,id',
            'type' => 'sometimes|required|string|in:percentage,fixed',
            'value' => 'sometimes|required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_active' => 'nullable|boolean',
        ]);

        $dto = DiscountDTO::fromRequest($request->all());
        $discount = $this->discountService->update($id, $dto);

        return ResponseHelper::success(new DiscountResource($discount), 'Discount updated successfully');
    }

    /**
     * Delete discount
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->discountService->delete($id);
        return ResponseHelper::success(null, 'Discount deleted successfully');
    }
}

