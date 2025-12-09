<?php

namespace App\Interfaces;

use App\DTOs\Order\OrderDTO;
use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderServiceInterface
{
    /**
     * Get all orders with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator;

    /**
     * Get order by ID
     *
     * @param string $id
     * @return Order
     */
    public function getById(string $id): Order;

    /**
     * Create new order
     *
     * @param OrderDTO $dto
     * @return Order
     */
    public function create(OrderDTO $dto): Order;

    /**
     * Update order
     *
     * @param string $id
     * @param OrderDTO $dto
     * @return Order
     */
    public function update(string $id, OrderDTO $dto): Order;

    /**
     * Delete order
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;

    /**
     * Checkout order
     *
     * @param string $id
     * @param string $paymentMethod
     * @return Order
     */
    public function checkout(string $id, string $paymentMethod): Order;

    /**
     * Update order status
     *
     * @param string $id
     * @param string $status
     * @return Order
     */
    public function updateStatus(string $id, string $status): Order;
}

