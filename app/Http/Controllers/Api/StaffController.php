<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Staff\StaffDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\StoreStaffRequest;
use App\Http\Requests\Staff\UpdateStaffRequest;
use App\Http\Resources\StaffResource;
use App\Interfaces\StaffServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    protected StaffServiceInterface $staffService;

    /**
     * @param StaffServiceInterface $staffService
     */
    public function __construct(StaffServiceInterface $staffService)
    {
        $this->staffService = $staffService;
    }

    /**
     * Get all staff
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'role', 'search', 'per_page']);
        $staff = $this->staffService->getAll($filters);

        return ResponseHelper::success(StaffResource::collection($staff)->response()->getData(true));
    }

    /**
     * Get staff by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $staff = $this->staffService->getById($id);
        return ResponseHelper::success(new StaffResource($staff));
    }

    /**
     * Create new staff
     *
     * @param StoreStaffRequest $request
     * @return JsonResponse
     */
    public function store(StoreStaffRequest $request): JsonResponse
    {
        $dto = StaffDTO::fromRequest($request->validated());
        $staff = $this->staffService->create($dto);

        return ResponseHelper::created(new StaffResource($staff), 'Staff created successfully');
    }

    /**
     * Update staff
     *
     * @param UpdateStaffRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UpdateStaffRequest $request, string $id): JsonResponse
    {
        $dto = StaffDTO::fromRequest($request->validated());
        $staff = $this->staffService->update($id, $dto);

        return ResponseHelper::success(new StaffResource($staff), 'Staff updated successfully');
    }

    /**
     * Delete staff
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->staffService->delete($id);
        return ResponseHelper::success(null, 'Staff deleted successfully');
    }
}

