<?php

namespace App\Http\Controllers;

use App\DTOs\Order\OrderDTO;
use App\Helpers\ResponseHelper;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Interfaces\OrderServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected OrderServiceInterface $orderService;

    /**
     * @param OrderServiceInterface $orderService
     */
    public function __construct(OrderServiceInterface $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Get all orders
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'status', 'shift_id', 'date_from', 'date_to', 'per_page']);
        
        // Don't pass shop_id from request if user is not admin - service will handle it
        $user = auth()->user();
        if ($user && $user->role && $user->role->name !== 'admin') {
            unset($filters['shop_id']);
        }
        
        $orders = $this->orderService->getAll($filters);
        
        return ResponseHelper::success(OrderResource::collection($orders)->response()->getData(true));
    }

    /**
     * Get order by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $order = $this->orderService->getById($id);
        return ResponseHelper::success(new OrderResource($order));
    }

    /**
     * Create new order
     *
     * @param StoreOrderRequest $request
     * @return JsonResponse
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        try {
            $dto = OrderDTO::fromRequest($request->validated());
            $order = $this->orderService->create($dto);
            
            return ResponseHelper::created(new OrderResource($order), 'Order created successfully');
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage(), 400);
        }
    }

    /**
     * Update order
     *
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $request->validate([
                'customer_id' => 'nullable|uuid|exists:customers,id',
                'table_id' => 'nullable|uuid|exists:tables,id',
                'discount_id' => 'nullable|uuid|exists:discounts,id',
                'customer_name' => 'nullable|string|max:255',
                'customer_phone' => 'nullable|string|max:50',
                'notes' => 'nullable|string',
                'items' => 'sometimes|array|min:1',
                'items.*.item_id' => 'required|uuid|exists:items,id',
                'items.*.variant_id' => 'nullable|uuid|exists:item_variants,id',
                'items.*.quantity' => 'required|integer|min:1',
            ]);

            $dto = OrderDTO::fromRequest($request->all());
            $order = $this->orderService->update($id, $dto);
            
            return ResponseHelper::success(new OrderResource($order), 'Order updated successfully');
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage(), 400);
        }
    }

    /**
     * Delete order
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $this->orderService->delete($id);
            return ResponseHelper::success(null, 'Order deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage(), 400);
        }
    }

    /**
     * Checkout order
     *
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function checkout(Request $request, string $id): JsonResponse
    {
        try {
            $request->validate([
                'payment_method' => 'required|string|in:cash,card,digital_wallet',
            ]);

            $order = $this->orderService->checkout($id, $request->payment_method);
            
            return ResponseHelper::success(new OrderResource($order), 'Order checked out successfully');
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage(), 400);
        }
    }

    /**
     * Update order status
     *
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        try {
            $request->validate([
                'status' => 'required|string|in:pending,paid,completed,cancelled',
            ]);

            $order = $this->orderService->updateStatus($id, $request->status);
            
            return ResponseHelper::success(new OrderResource($order), 'Order status updated successfully');
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage(), 400);
        }
    }
}

