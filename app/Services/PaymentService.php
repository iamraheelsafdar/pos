<?php

namespace App\Services;

use App\DTOs\Payment\PaymentDTO;
use App\Interfaces\PaymentServiceInterface;
use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class PaymentService implements PaymentServiceInterface
{
    use HasShopAccess;

    /**
     * Get all payments with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Payment::with(['order', 'shop']);

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
        }

        if (isset($filters['order_id'])) {
            $query->where('order_id', $filters['order_id']);
        }

        if (isset($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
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
     * Get payment by ID
     *
     * @param string $id
     * @return Payment
     */
    public function getById(string $id): Payment
    {
        return Payment::with(['order', 'shop'])->findOrFail($id);
    }

    /**
     * Create new payment
     *
     * @param PaymentDTO $dto
     * @return Payment
     */
    public function create(PaymentDTO $dto): Payment
    {
        return Payment::create([
            'id' => (string) Str::uuid(),
            'order_id' => $dto->orderId,
            'shop_id' => $dto->shopId,
            'amount' => $dto->amount,
            'payment_method' => $dto->paymentMethod,
            'payment_type' => $dto->paymentType,
            'reference_number' => $dto->referenceNumber,
            'notes' => $dto->notes,
        ]);
    }

    /**
     * Delete payment
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $payment = Payment::findOrFail($id);
        return $payment->delete();
    }
}

