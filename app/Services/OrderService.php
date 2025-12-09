<?php

namespace App\Services;

use App\DTOs\Order\OrderDTO;
use App\Interfaces\OrderServiceInterface;
use App\Models\Item;
use App\Models\ItemVariant;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService implements OrderServiceInterface
{
    /**
     * Get all orders with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Order::with(['shop', 'cashier', 'customer', 'table', 'discount', 'shift', 'orderItems.item', 'orderItems.variant']);

        if (isset($filters['shop_id'])) {
            $query->where('shop_id', $filters['shop_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['shift_id'])) {
            $query->where('shift_id', $filters['shift_id']);
        }

        if (isset($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get order by ID
     *
     * @param string $id
     * @return Order
     */
    public function getById(string $id): Order
    {
        return Order::with(['shop', 'cashier', 'customer', 'table', 'discount', 'shift', 'orderItems.item', 'orderItems.variant'])->findOrFail($id);
    }

    /**
     * Create new order
     *
     * @param OrderDTO $dto
     * @return Order
     */
    public function create(OrderDTO $dto): Order
    {
        return DB::transaction(function () use ($dto) {
            $order = Order::create([
                'id' => (string) Str::uuid(),
                'shop_id' => $dto->shopId,
                'cashier_id' => $dto->cashierId,
                'customer_id' => $dto->customerId,
                'table_id' => $dto->tableId,
                'discount_id' => $dto->discountId,
                'shift_id' => $dto->shiftId,
                'order_number' => $this->generateOrderNumber(),
                'type' => $dto->type,
                'customer_name' => $dto->customerName,
                'customer_phone' => $dto->customerPhone,
                'notes' => $dto->notes,
                'payment_method' => $dto->paymentMethod ?? 'cash',
                'status' => 'pending',
                'subtotal' => 0,
                'discount' => 0,
                'tax' => 0,
                'service_charges' => 0,
                'total_amount' => 0,
            ]);

            $subtotal = 0;
            foreach ($dto->items as $itemData) {
                // Ensure item_id is a string, not an object
                $itemId = is_array($itemData) ? ($itemData['item_id'] ?? null) : ($itemData->item_id ?? null);
                if (is_object($itemId)) {
                    $itemId = $itemId->id ?? $itemId;
                }
                
                if (!$itemId) {
                    throw new \InvalidArgumentException('Item ID is required for each order item');
                }
                
                $item = Item::findOrFail($itemId);
                
                // Handle variant_id similarly
                $variantId = null;
                if (isset($itemData['variant_id']) && $itemData['variant_id']) {
                    $variantId = is_object($itemData['variant_id']) ? ($itemData['variant_id']->id ?? $itemData['variant_id']) : $itemData['variant_id'];
                    $variant = ItemVariant::findOrFail($variantId);
                } else {
                    $variant = null;
                }
                
                $price = $variant ? $variant->price : $item->price;
                $quantity = is_array($itemData) ? ($itemData['quantity'] ?? 1) : ($itemData->quantity ?? 1);
                $total = $price * $quantity;
                $subtotal += $total;

                OrderItem::create([
                    'id' => (string) Str::uuid(),
                    'order_id' => $order->id,
                    'item_id' => $item->id,
                    'variant_id' => $variant?->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => $total,
                ]);
            }

            $discountAmount = 0;
            if ($dto->discountId) {
                $discount = \App\Models\Discount::findOrFail($dto->discountId);
                if ($discount->type === 'percentage') {
                    $discountAmount = ($subtotal * $discount->value) / 100;
                    if ($discount->max_discount) {
                        $discountAmount = min($discountAmount, $discount->max_discount);
                    }
                } else {
                    $discountAmount = $discount->value;
                }
            }

            $tax = $subtotal * 0.1; // 10% tax (configurable)
            $serviceCharges = $subtotal * 0.05; // 5% service charges (configurable)
            $totalAmount = $subtotal - $discountAmount + $tax + $serviceCharges;

            $order->update([
                'subtotal' => $subtotal,
                'discount' => $discountAmount,
                'tax' => $tax,
                'service_charges' => $serviceCharges,
                'total_amount' => $totalAmount,
                'status' => 'paid', // Assuming immediate payment for simplicity
            ]);

            // Update customer stats if customer exists and order is paid/completed
            if ($order->customer_id && in_array($order->status, ['paid', 'completed'])) {
                $customer = $order->customer;
                $customer->increment('total_orders');
                $customer->increment('total_spent', $totalAmount);
                $customer->update(['last_visit' => now()]);
            }

            return $order->fresh(['shop', 'cashier', 'customer', 'table', 'discount', 'shift', 'orderItems.item', 'orderItems.variant']);
        });
    }

    /**
     * Update order
     *
     * @param string $id
     * @param OrderDTO $dto
     * @return Order
     */
    public function update(string $id, OrderDTO $dto): Order
    {
        $order = Order::findOrFail($id);
        
        if ($order->status === 'completed') {
            throw new \Exception('Cannot update completed order');
        }

        return DB::transaction(function () use ($order, $dto) {
            $order->update([
                'customer_id' => $dto->customerId,
                'table_id' => $dto->tableId,
                'discount_id' => $dto->discountId,
                'customer_name' => $dto->customerName,
                'customer_phone' => $dto->customerPhone,
                'notes' => $dto->notes,
            ]);

            if (!empty($dto->items)) {
                $order->orderItems()->delete();
                
                $subtotal = 0;
                foreach ($dto->items as $itemData) {
                    $item = Item::findOrFail($itemData['item_id']);
                    $variant = isset($itemData['variant_id']) ? ItemVariant::findOrFail($itemData['variant_id']) : null;
                    
                    $price = $variant ? $variant->price : $item->price;
                    $quantity = $itemData['quantity'];
                    $total = $price * $quantity;
                    $subtotal += $total;

                    OrderItem::create([
                        'id' => (string) Str::uuid(),
                        'order_id' => $order->id,
                        'item_id' => $item->id,
                        'variant_id' => $variant?->id,
                        'quantity' => $quantity,
                        'price' => $price,
                        'total' => $total,
                    ]);
                }

                $discountAmount = 0;
                if ($dto->discountId) {
                    $discount = \App\Models\Discount::findOrFail($dto->discountId);
                    if ($discount->type === 'percentage') {
                        $discountAmount = ($subtotal * $discount->value) / 100;
                        if ($discount->max_discount) {
                            $discountAmount = min($discountAmount, $discount->max_discount);
                        }
                    } else {
                        $discountAmount = $discount->value;
                    }
                }

                $tax = $subtotal * 0.1;
                $serviceCharges = $subtotal * 0.05;
                $totalAmount = $subtotal - $discountAmount + $tax + $serviceCharges;

                $order->update([
                    'subtotal' => $subtotal,
                    'discount' => $discountAmount,
                    'tax' => $tax,
                    'service_charges' => $serviceCharges,
                    'total_amount' => $totalAmount,
                ]);
            }

            return $order->fresh(['shop', 'cashier', 'customer', 'table', 'discount', 'shift', 'orderItems.item', 'orderItems.variant']);
        });
    }

    /**
     * Delete order
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $order = Order::findOrFail($id);
        
        if ($order->status === 'completed') {
            throw new \Exception('Cannot delete completed order');
        }

        return DB::transaction(function () use ($order) {
            $order->orderItems()->delete();
            return $order->delete();
        });
    }

    /**
     * Checkout order
     *
     * @param string $id
     * @param string $paymentMethod
     * @return Order
     */
    public function checkout(string $id, string $paymentMethod): Order
    {
        $order = Order::findOrFail($id);
        
        if ($order->status === 'completed') {
            throw new \Exception('Order already completed');
        }

        $order->update([
            'status' => 'completed',
            'payment_method' => $paymentMethod,
        ]);

        // Update customer stats if customer exists
        if ($order->customer_id) {
            $customer = $order->customer;
            $customer->increment('total_orders');
            $customer->increment('total_spent', $order->total_amount);
            $customer->update(['last_visit' => now()]);
        }

        return $order->fresh(['shop', 'cashier', 'customer', 'table', 'discount', 'shift', 'orderItems.item', 'orderItems.variant']);
    }

    /**
     * Update order status
     *
     * @param string $id
     * @param string $status
     * @return Order
     */
    public function updateStatus(string $id, string $status): Order
    {
        $order = Order::findOrFail($id);
        $oldStatus = $order->status;
        
        $order->update([
            'status' => $status,
        ]);

        // Update customer stats when order becomes paid/completed
        if ($order->customer_id && in_array($status, ['paid', 'completed']) && !in_array($oldStatus, ['paid', 'completed'])) {
            $customer = $order->customer;
            $customer->increment('total_orders');
            $customer->increment('total_spent', $order->total_amount);
            $customer->update(['last_visit' => now()]);
        }

        return $order->fresh(['shop', 'cashier', 'customer', 'table', 'discount', 'shift', 'orderItems.item', 'orderItems.variant']);
    }

    /**
     * Generate unique order number
     *
     * @return string
     */
    private function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'ORD-' . strtoupper(Str::random(8));
        } while (Order::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }
}

