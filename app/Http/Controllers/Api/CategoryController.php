<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Category\CategoryDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Interfaces\CategoryServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected CategoryServiceInterface $categoryService;

    /**
     * @param CategoryServiceInterface $categoryService
     */
    public function __construct(CategoryServiceInterface $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    /**
     * Get all categories
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'search', 'per_page']);
        $categories = $this->categoryService->getAll($filters);

        return ResponseHelper::success(CategoryResource::collection($categories)->response()->getData(true));
    }

    /**
     * Get category by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $category = $this->categoryService->getById($id);
        return ResponseHelper::success(new CategoryResource($category));
    }

    /**
     * Create new category
     *
     * @param StoreCategoryRequest $request
     * @return JsonResponse
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $dto = CategoryDTO::fromRequest($request->validated());
        $category = $this->categoryService->create($dto);

        return ResponseHelper::created(new CategoryResource($category), 'Category created successfully');
    }

    /**
     * Update category
     *
     * @param UpdateCategoryRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UpdateCategoryRequest $request, string $id): JsonResponse
    {
        $dto = CategoryDTO::fromRequest($request->validated());
        $category = $this->categoryService->update($id, $dto);

        return ResponseHelper::success(new CategoryResource($category), 'Category updated successfully');
    }

    /**
     * Delete category
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->categoryService->delete($id);
        return ResponseHelper::success(null, 'Category deleted successfully');
    }
}

