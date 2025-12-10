<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Salary\SalaryDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Salary\StoreSalaryRequest;
use App\Http\Requests\Salary\UpdateSalaryRequest;
use App\Http\Resources\SalaryResource;
use App\Interfaces\SalaryServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    protected SalaryServiceInterface $salaryService;

    /**
     * @param SalaryServiceInterface $salaryService
     */
    public function __construct(SalaryServiceInterface $salaryService)
    {
        $this->salaryService = $salaryService;
    }

    /**
     * Get all salaries
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'staff_id', 'month', 'status', 'per_page']);
        $salaries = $this->salaryService->getAll($filters);

        return ResponseHelper::success(SalaryResource::collection($salaries)->response()->getData(true));
    }

    /**
     * Get salary by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $salary = $this->salaryService->getById($id);
        return ResponseHelper::success(new SalaryResource($salary));
    }

    /**
     * Create new salary
     *
     * @param StoreSalaryRequest $request
     * @return JsonResponse
     */
    public function store(StoreSalaryRequest $request): JsonResponse
    {
        $dto = SalaryDTO::fromRequest($request->validated());
        $salary = $this->salaryService->create($dto);

        return ResponseHelper::created(new SalaryResource($salary), 'Salary created successfully');
    }

    /**
     * Update salary
     *
     * @param UpdateSalaryRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UpdateSalaryRequest $request, string $id): JsonResponse
    {
        $dto = SalaryDTO::fromRequest($request->validated());
        $salary = $this->salaryService->update($id, $dto);

        return ResponseHelper::success(new SalaryResource($salary), 'Salary updated successfully');
    }

    /**
     * Delete salary
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->salaryService->delete($id);
        return ResponseHelper::success(null, 'Salary deleted successfully');
    }
}

