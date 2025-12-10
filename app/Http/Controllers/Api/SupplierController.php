<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Supplier\SupplierDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Supplier\StoreSupplierRequest;
use App\Http\Resources\SupplierResource;
use App\Interfaces\SupplierServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    protected SupplierServiceInterface $supplierService;

    /**
     * @param SupplierServiceInterface $supplierService
     */
    public function __construct(SupplierServiceInterface $supplierService)
    {
        $this->supplierService = $supplierService;
    }

    /**
     * Get all suppliers
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'is_active', 'search', 'per_page']);
        $suppliers = $this->supplierService->getAll($filters);

        return ResponseHelper::success(SupplierResource::collection($suppliers)->response()->getData(true));
    }

    /**
     * Get supplier by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $supplier = $this->supplierService->getById($id);
        return ResponseHelper::success(new SupplierResource($supplier));
    }

    /**
     * Create new supplier
     *
     * @param StoreSupplierRequest $request
     * @return JsonResponse
     */
    public function store(StoreSupplierRequest $request): JsonResponse
    {
        $dto = SupplierDTO::fromRequest($request->validated());
        $supplier = $this->supplierService->create($dto);

        return ResponseHelper::created(new SupplierResource($supplier), 'Supplier created successfully');
    }

    /**
     * Update supplier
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
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $dto = SupplierDTO::fromRequest($request->all());
        $supplier = $this->supplierService->update($id, $dto);

        return ResponseHelper::success(new SupplierResource($supplier), 'Supplier updated successfully');
    }

    /**
     * Delete supplier
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->supplierService->delete($id);
        return ResponseHelper::success(null, 'Supplier deleted successfully');
    }
}

