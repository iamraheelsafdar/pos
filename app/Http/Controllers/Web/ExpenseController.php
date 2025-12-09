<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Interfaces\ExpenseServiceInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    protected ExpenseServiceInterface $expenseService;

    /**
     * @param ExpenseServiceInterface $expenseService
     */
    public function __construct(ExpenseServiceInterface $expenseService)
    {
        $this->expenseService = $expenseService;
    }

    /**
     * Show expenses list page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        return view('expenses.index');
    }

    /**
     * Show expense details page
     *
     * @param string $id
     * @return View
     */
    public function show(string $id): View
    {
        return view('expenses.show', ['id' => $id]);
    }
}

