<?php

namespace App\Services;

use App\DTOs\Shift\ShiftDTO;
use App\Interfaces\ShiftServiceInterface;
use App\Models\Order;
use App\Models\Shift;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class ShiftService implements ShiftServiceInterface
{
    use HasShopAccess;

    /**
     * Get all shifts with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Shift::with(['shop', 'cashier'])->withCount('orders');

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
        }

        if (isset($filters['cashier_id'])) {
            $query->where('cashier_id', $filters['cashier_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['date'])) {
            $query->whereDate('date', $filters['date']);
        }

        return $query->orderBy('date', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get shift by ID
     *
     * @param string $id
     * @return Shift
     */
    public function getById(string $id): Shift
    {
        return Shift::with(['shop', 'cashier'])->withCount('orders')->findOrFail($id);
    }

    /**
     * Create new shift
     *
     * @param ShiftDTO $dto
     * @return Shift
     */
    public function create(ShiftDTO $dto): Shift
    {
        return Shift::create([
            'id' => (string) Str::uuid(),
            'shop_id' => $dto->shopId,
            'cashier_id' => $dto->cashierId,
            'date' => $dto->date,
            'start_time' => $dto->startTime ?? now()->format('H:i:s'),
            'end_time' => $dto->endTime,
            'opening_balance' => $dto->openingBalance,
            'closing_balance' => $dto->closingBalance,
            'expected_cash' => $dto->expectedCash,
            'actual_cash' => $dto->actualCash,
            'notes' => $dto->notes,
            'status' => $dto->status,
            'difference' => 0,
        ]);
    }

    /**
     * Update shift
     *
     * @param string $id
     * @param ShiftDTO $dto
     * @return Shift
     */
    public function update(string $id, ShiftDTO $dto): Shift
    {
        $shift = Shift::findOrFail($id);
        
        $shift->update([
            'shop_id' => $dto->shopId,
            'cashier_id' => $dto->cashierId,
            'date' => $dto->date,
            'start_time' => $dto->startTime,
            'end_time' => $dto->endTime,
            'opening_balance' => $dto->openingBalance,
            'closing_balance' => $dto->closingBalance,
            'expected_cash' => $dto->expectedCash,
            'actual_cash' => $dto->actualCash,
            'notes' => $dto->notes,
            'status' => $dto->status,
        ]);

        if ($dto->actualCash !== null && $dto->expectedCash !== null) {
            $shift->update(['difference' => $dto->actualCash - $dto->expectedCash]);
        }

        return $shift->fresh(['shop', 'cashier'])->loadCount('orders');
    }

    /**
     * Close shift
     *
     * @param string $id
     * @param float $actualCash
     * @return Shift
     */
    public function close(string $id, float $actualCash): Shift
    {
        $shift = Shift::findOrFail($id);
        
        if ($shift->status === 'closed') {
            throw new \Exception('Shift already closed');
        }

        $orders = Order::where('shift_id', $shift->id)->where('status', 'completed')->get();
        $totalCash = $orders->where('payment_method', 'cash')->sum('total_amount');
        $expectedCash = $shift->opening_balance + $totalCash;
        $difference = $actualCash - $expectedCash;

        $shift->update([
            'status' => 'closed',
            'end_time' => now()->format('H:i:s'),
            'closing_balance' => $actualCash,
            'expected_cash' => $expectedCash,
            'actual_cash' => $actualCash,
            'difference' => $difference,
        ]);

        return $shift->fresh(['shop', 'cashier'])->loadCount('orders');
    }
}

