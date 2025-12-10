<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Customer\CustomerDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Http\Resources\CustomerResource;
use App\Interfaces\CustomerServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    protected CustomerServiceInterface $customerService;

    /**
     * @param CustomerServiceInterface $customerService
     */
    public function __construct(CustomerServiceInterface $customerService)
    {
        $this->customerService = $customerService;
    }

    /**
     * Get all customers
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'search', 'per_page']);
        $customers = $this->customerService->getAll($filters);

        return ResponseHelper::success(CustomerResource::collection($customers)->response()->getData(true));
    }

    /**
     * Get customer by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $customer = $this->customerService->getById($id);
        return ResponseHelper::success(new CustomerResource($customer));
    }

    /**
     * Create new customer
     *
     * @param StoreCustomerRequest $request
     * @return JsonResponse
     */
    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $dto = CustomerDTO::fromRequest($request->validated());
        $customer = $this->customerService->create($dto);

        return ResponseHelper::created(new CustomerResource($customer), 'Customer created successfully');
    }

    /**
     * Update customer
     *
     * @param UpdateCustomerRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UpdateCustomerRequest $request, string $id): JsonResponse
    {
        $dto = CustomerDTO::fromRequest($request->validated());
        $customer = $this->customerService->update($id, $dto);

        return ResponseHelper::success(new CustomerResource($customer), 'Customer updated successfully');
    }

    /**
     * Delete customer
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->customerService->delete($id);
        return ResponseHelper::success(null, 'Customer deleted successfully');
    }
}

