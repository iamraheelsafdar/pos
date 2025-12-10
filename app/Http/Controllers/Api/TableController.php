<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Table\TableDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Table\StoreTableRequest;
use App\Http\Resources\TableResource;
use App\Interfaces\TableServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TableController extends Controller
{
    protected TableServiceInterface $tableService;

    /**
     * @param TableServiceInterface $tableService
     */
    public function __construct(TableServiceInterface $tableService)
    {
        $this->tableService = $tableService;
    }

    /**
     * Get all tables
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'status', 'search', 'per_page']);
        $tables = $this->tableService->getAll($filters);

        return ResponseHelper::success(TableResource::collection($tables)->response()->getData(true));
    }

    /**
     * Get table by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $table = $this->tableService->getById($id);
        return ResponseHelper::success(new TableResource($table));
    }

    /**
     * Create new table
     *
     * @param StoreTableRequest $request
     * @return JsonResponse
     */
    public function store(StoreTableRequest $request): JsonResponse
    {
        $dto = TableDTO::fromRequest($request->validated());
        $table = $this->tableService->create($dto);

        return ResponseHelper::created(new TableResource($table), 'Table created successfully');
    }

    /**
     * Update table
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
            'capacity' => 'sometimes|required|integer|min:1',
            'status' => 'nullable|string|in:available,occupied,reserved,maintenance',
            'notes' => 'nullable|string',
        ]);

        $dto = TableDTO::fromRequest($request->all());
        $table = $this->tableService->update($id, $dto);

        return ResponseHelper::success(new TableResource($table), 'Table updated successfully');
    }

    /**
     * Delete table
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->tableService->delete($id);
        return ResponseHelper::success(null, 'Table deleted successfully');
    }
}

