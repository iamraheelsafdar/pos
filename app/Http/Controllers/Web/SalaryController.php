<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Interfaces\SalaryServiceInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalaryController extends Controller
{
    protected SalaryServiceInterface $salaryService;

    /**
     * @param SalaryServiceInterface $salaryService
     */
    public function __construct(SalaryServiceInterface $salaryService)
    {
        $this->salaryService = $salaryService;
    }

    /**
     * Show salaries list page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        return view('salaries.index');
    }

    /**
     * Show salary details page
     *
     * @param string $id
     * @return View
     */
    public function show(string $id): View
    {
        return view('salaries.show', ['id' => $id]);
    }
}

