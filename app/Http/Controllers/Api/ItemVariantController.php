<?php

namespace App\Http\Controllers\Api;

use App\DTOs\ItemVariant\ItemVariantDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ItemVariant\StoreItemVariantRequest;
use App\Http\Requests\ItemVariant\UpdateItemVariantRequest;
use App\Http\Resources\ItemVariantResource;
use App\Models\ItemVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class ItemVariantController extends Controller
{
    /**
     * Get all variants for an item
     *
     * @param string $itemId
     * @return JsonResponse
     */
    public function index(string $itemId): JsonResponse
    {
        $variants = ItemVariant::where('item_id', $itemId)->get();
        return ResponseHelper::success(ItemVariantResource::collection($variants));
    }

    /**
     * Get variant by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $variant = ItemVariant::findOrFail($id);
        return ResponseHelper::success(new ItemVariantResource($variant));
    }

    /**
     * Create new variant
     *
     * @param StoreItemVariantRequest $request
     * @return JsonResponse
     */
    public function store(StoreItemVariantRequest $request): JsonResponse
    {
        $dto = ItemVariantDTO::fromRequest($request->validated());

        $variant = ItemVariant::create([
            'id' => (string) Str::uuid(),
            'item_id' => $dto->itemId,
            'name' => $dto->name,
            'price' => $dto->price,
            'cost' => $dto->cost,
        ]);

        return ResponseHelper::created(new ItemVariantResource($variant), 'Variant created successfully');
    }

    /**
     * Update variant
     *
     * @param UpdateItemVariantRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UpdateItemVariantRequest $request, string $id): JsonResponse
    {
        $variant = ItemVariant::findOrFail($id);

        $variant->update($request->only(['name', 'price', 'cost']));

        return ResponseHelper::success(new ItemVariantResource($variant->fresh()), 'Variant updated successfully');
    }

    /**
     * Delete variant
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $variant = ItemVariant::findOrFail($id);
        $variant->delete();

        return ResponseHelper::success(null, 'Variant deleted successfully');
    }
}

