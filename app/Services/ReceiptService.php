<?php

namespace App\Services;

use App\DTOs\Receipt\ReceiptDTO;
use App\Interfaces\ReceiptServiceInterface;
use App\Models\Receipt;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class ReceiptService implements ReceiptServiceInterface
{
    use HasShopAccess;

    /**
     * Get all receipts with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Receipt::with(['order', 'shop']);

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

        if (isset($filters['is_printed'])) {
            $query->where('is_printed', $filters['is_printed']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get receipt by ID
     *
     * @param string $id
     * @return Receipt
     */
    public function getById(string $id): Receipt
    {
        return Receipt::with(['order', 'shop'])->findOrFail($id);
    }

    /**
     * Create new receipt
     *
     * @param ReceiptDTO $dto
     * @return Receipt
     */
    public function create(ReceiptDTO $dto): Receipt
    {
        return Receipt::create([
            'id' => (string) Str::uuid(),
            'order_id' => $dto->orderId,
            'shop_id' => $dto->shopId,
            'receipt_number' => $dto->receiptNumber,
            'receipt_data' => $dto->receiptData,
            'is_printed' => $dto->isPrinted,
            'printed_at' => $dto->isPrinted ? now() : null,
        ]);
    }

    /**
     * Mark receipt as printed
     *
     * @param string $id
     * @return Receipt
     */
    public function markAsPrinted(string $id): Receipt
    {
        $receipt = Receipt::findOrFail($id);
        $receipt->update([
            'is_printed' => true,
            'printed_at' => now(),
        ]);

        return $receipt->fresh(['order', 'shop']);
    }
}

