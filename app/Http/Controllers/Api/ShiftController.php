<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Shift\ShiftDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Shift\StoreShiftRequest;
use App\Http\Resources\ShiftResource;
use App\Interfaces\ShiftServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    protected ShiftServiceInterface $shiftService;

    /**
     * @param ShiftServiceInterface $shiftService
     */
    public function __construct(ShiftServiceInterface $shiftService)
    {
        $this->shiftService = $shiftService;
    }

    /**
     * Get all shifts
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'cashier_id', 'status', 'date', 'per_page']);
        $shifts = $this->shiftService->getAll($filters);

        return ResponseHelper::success(ShiftResource::collection($shifts)->response()->getData(true));
    }

    /**
     * Get shift by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $shift = $this->shiftService->getById($id);
        return ResponseHelper::success(new ShiftResource($shift));
    }

    /**
     * Create new shift
     *
     * @param StoreShiftRequest $request
     * @return JsonResponse
     */
    public function store(StoreShiftRequest $request): JsonResponse
    {
        $dto = ShiftDTO::fromRequest($request->validated());
        $shift = $this->shiftService->create($dto);

        return ResponseHelper::created(new ShiftResource($shift), 'Shift created successfully');
    }

    /**
     * Update shift
     *
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'shop_id' => 'sometimes|required|uuid|exists:shops,id',
            'cashier_id' => 'sometimes|required|uuid|exists:users,id',
            'date' => 'sometimes|required|date',
            'start_time' => 'nullable|date_format:H:i:s',
            'end_time' => 'nullable|date_format:H:i:s|after:start_time',
            'opening_balance' => 'sometimes|required|numeric|min:0',
            'closing_balance' => 'nullable|numeric|min:0',
            'expected_cash' => 'nullable|numeric|min:0',
            'actual_cash' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'status' => 'nullable|string|in:open,closed',
        ]);

        $dto = ShiftDTO::fromRequest($request->all());
        $shift = $this->shiftService->update($id, $dto);

        return ResponseHelper::success(new ShiftResource($shift), 'Shift updated successfully');
    }

    /**
     * Close shift
     *
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function close(Request $request, string $id): JsonResponse
    {
        try {
            $request->validate([
                'actual_cash' => 'required|numeric|min:0',
            ]);

            $shift = $this->shiftService->close($id, $request->actual_cash);

            return ResponseHelper::success(new ShiftResource($shift), 'Shift closed successfully');
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage(), 400);
        }
    }
}

