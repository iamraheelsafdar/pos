<?php

namespace App\Services;

use App\DTOs\Salary\SalaryDTO;
use App\Interfaces\SalaryServiceInterface;
use App\Models\Salary;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Traits\HasShopAccess;

class SalaryService implements SalaryServiceInterface
{
    use HasShopAccess;

    /**
     * Get all salaries with pagination
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Salary::with(['staff', 'shop']);

        // Apply role-based shop filtering
        $this->applyShopFilter($query);

        // Allow explicit shop_id filter for admin
        if (isset($filters['shop_id'])) {
            $user = auth()->user();
            if ($user && $user->role && $user->role->name === 'admin') {
                $query->where('shop_id', $filters['shop_id']);
            }
        }

        if (isset($filters['staff_id'])) {
            $query->where('staff_id', $filters['staff_id']);
        }

        if (isset($filters['month'])) {
            $query->where('month', $filters['month']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('month', 'desc')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get salary by ID
     *
     * @param string $id
     * @return Salary
     */
    public function getById(string $id): Salary
    {
        return Salary::with(['staff', 'shop'])->findOrFail($id);
    }

    /**
     * Create new salary
     *
     * @param SalaryDTO $dto
     * @return Salary
     */
    public function create(SalaryDTO $dto): Salary
    {
        return Salary::create([
            'id' => (string) Str::uuid(),
            'staff_id' => $dto->staffId,
            'shop_id' => $dto->shopId,
            'month' => $dto->month,
            'base_salary' => $dto->baseSalary,
            'bonus' => $dto->bonus,
            'deduction' => $dto->deduction,
            'paid_amount' => $dto->paidAmount,
            'status' => $dto->status,
        ]);
    }

    /**
     * Update salary
     *
     * @param string $id
     * @param SalaryDTO $dto
     * @return Salary
     */
    public function update(string $id, SalaryDTO $dto): Salary
    {
        $salary = Salary::findOrFail($id);
        
        $salary->update([
            'staff_id' => $dto->staffId,
            'shop_id' => $dto->shopId,
            'month' => $dto->month,
            'base_salary' => $dto->baseSalary,
            'bonus' => $dto->bonus,
            'deduction' => $dto->deduction,
            'paid_amount' => $dto->paidAmount,
            'status' => $dto->status,
        ]);

        return $salary->fresh(['staff', 'shop']);
    }

    /**
     * Delete salary
     *
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        $salary = Salary::findOrFail($id);
        return $salary->delete();
    }
}

