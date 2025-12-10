<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Expense\ExpenseDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Expense\StoreExpenseRequest;
use App\Http\Requests\Expense\UpdateExpenseRequest;
use App\Http\Resources\ExpenseResource;
use App\Interfaces\ExpenseServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    protected ExpenseServiceInterface $expenseService;

    /**
     * @param ExpenseServiceInterface $expenseService
     */
    public function __construct(ExpenseServiceInterface $expenseService)
    {
        $this->expenseService = $expenseService;
    }

    /**
     * Get all expenses
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'category', 'date_from', 'date_to', 'per_page']);
        $expenses = $this->expenseService->getAll($filters);

        return ResponseHelper::success(ExpenseResource::collection($expenses)->response()->getData(true));
    }

    /**
     * Get expense by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $expense = $this->expenseService->getById($id);
        return ResponseHelper::success(new ExpenseResource($expense));
    }

    /**
     * Create new expense
     *
     * @param StoreExpenseRequest $request
     * @return JsonResponse
     */
    public function store(StoreExpenseRequest $request): JsonResponse
    {
        $dto = ExpenseDTO::fromRequest($request->validated());
        $expense = $this->expenseService->create($dto);

        return ResponseHelper::created(new ExpenseResource($expense), 'Expense created successfully');
    }

    /**
     * Update expense
     *
     * @param UpdateExpenseRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UpdateExpenseRequest $request, string $id): JsonResponse
    {
        $dto = ExpenseDTO::fromRequest($request->validated());
        $expense = $this->expenseService->update($id, $dto);

        return ResponseHelper::success(new ExpenseResource($expense), 'Expense updated successfully');
    }

    /**
     * Delete expense
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->expenseService->delete($id);
        return ResponseHelper::success(null, 'Expense deleted successfully');
    }
}

