<?php

namespace App\Http\Controllers\Api;

use App\DTOs\ItemIngredient\ItemIngredientDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ItemIngredient\StoreItemIngredientRequest;
use App\Http\Requests\ItemIngredient\UpdateItemIngredientRequest;
use App\Http\Resources\ItemIngredientResource;
use App\Interfaces\ItemIngredientServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemIngredientController extends Controller
{
    protected ItemIngredientServiceInterface $ingredientService;

    /**
     * @param ItemIngredientServiceInterface $ingredientService
     */
    public function __construct(ItemIngredientServiceInterface $ingredientService)
    {
        $this->ingredientService = $ingredientService;
    }

    /**
     * Get all item ingredients
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['item_id', 'inventory_item_id', 'per_page']);
        $ingredients = $this->ingredientService->getAll($filters);

        return ResponseHelper::success(ItemIngredientResource::collection($ingredients)->response()->getData(true));
    }

    /**
     * Get item ingredient by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $ingredient = $this->ingredientService->getById($id);
        return ResponseHelper::success(new ItemIngredientResource($ingredient));
    }

    /**
     * Create new item ingredient
     *
     * @param StoreItemIngredientRequest $request
     * @return JsonResponse
     */
    public function store(StoreItemIngredientRequest $request): JsonResponse
    {
        $dto = ItemIngredientDTO::fromRequest($request->validated());
        $ingredient = $this->ingredientService->create($dto);

        return ResponseHelper::created(new ItemIngredientResource($ingredient), 'Item ingredient created successfully');
    }

    /**
     * Update item ingredient
     *
     * @param UpdateItemIngredientRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UpdateItemIngredientRequest $request, string $id): JsonResponse
    {
        $dto = ItemIngredientDTO::fromRequest($request->validated());
        $ingredient = $this->ingredientService->update($id, $dto);

        return ResponseHelper::success(new ItemIngredientResource($ingredient), 'Item ingredient updated successfully');
    }

    /**
     * Delete item ingredient
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->ingredientService->delete($id);
        return ResponseHelper::success(null, 'Item ingredient deleted successfully');
    }
}

