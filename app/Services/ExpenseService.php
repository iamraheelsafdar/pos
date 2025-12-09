<?php

namespace App\Services;

use App\DTOs\Expense\ExpenseDTO;
use App\Interfaces\ExpenseServiceInterface;
use App\Models\Expense;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class ExpenseService implements ExpenseServiceInterface
{
    use HasShopAccess;

    /**
     * Get all expenses with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Expense::with('shop');

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
        }

        if (isset($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (isset($filters['date_from'])) {
            $query->whereDate('date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('date', '<=', $filters['date_to']);
        }

        return $query->orderBy('date', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get expense by ID
     *
     * @param string $id
     * @return Expense
     */
    public function getById(string $id): Expense
    {
        return Expense::with('shop')->findOrFail($id);
    }

    /**
     * Create new expense
     *
     * @param ExpenseDTO $dto
     * @return Expense
     */
    public function create(ExpenseDTO $dto): Expense
    {
        return Expense::create([
            'id' => (string) Str::uuid(),
            'shop_id' => $dto->shopId,
            'category' => $dto->category,
            'amount' => $dto->amount,
            'date' => $dto->date,
            'note' => $dto->note,
        ]);
    }

    /**
     * Update expense
     *
     * @param string $id
     * @param ExpenseDTO $dto
     * @return Expense
     */
    public function update(string $id, ExpenseDTO $dto): Expense
    {
        $expense = Expense::findOrFail($id);
        
        $expense->update([
            'shop_id' => $dto->shopId,
            'category' => $dto->category,
            'amount' => $dto->amount,
            'date' => $dto->date,
            'note' => $dto->note,
        ]);

        return $expense->fresh(['shop']);
    }

    /**
     * Delete expense
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $expense = Expense::findOrFail($id);
        return $expense->delete();
    }
}

