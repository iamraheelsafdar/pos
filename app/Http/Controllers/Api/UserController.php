<?php

namespace App\Http\Controllers\Api;

use App\DTOs\User\UserDTO;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Helpers\ResponseHelper;
use App\Interfaces\UserServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends \App\Http\Controllers\Controller
{
    protected UserServiceInterface $userService;

    /**
     * @param UserServiceInterface $userService
     */
    public function __construct(UserServiceInterface $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['search', 'role_id', 'shop_id', 'per_page']);
            $users = $this->userService->getAll($filters);

            return ResponseHelper::success(
                UserResource::collection($users)->response()->getData(true),
                'Users retrieved successfully'
            );
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreUserRequest $request
     * @return JsonResponse
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        try {
            $dto = UserDTO::fromRequest($request->validated());
            $user = $this->userService->create($dto);

            return ResponseHelper::created(
                new UserResource($user),
                'User created successfully'
            );
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        try {
            $user = $this->userService->getById($id);

            return ResponseHelper::success(
                new UserResource($user),
                'User retrieved successfully'
            );
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateUserRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UpdateUserRequest $request, string $id): JsonResponse
    {
        try {
            $validated = $request->validated();
            
            // If password is not provided, remove it from the data
            if (empty($validated['password'])) {
                unset($validated['password']);
            }
            
            $dto = UserDTO::fromRequest($validated);
            $user = $this->userService->update($id, $dto);

            return ResponseHelper::success(
                new UserResource($user),
                'User updated successfully'
            );
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $this->userService->delete($id);

            return ResponseHelper::success(
                null,
                'User deleted successfully'
            );
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage());
        }
    }
}

