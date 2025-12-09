<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Interfaces\StaffServiceInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    protected StaffServiceInterface $staffService;

    /**
     * @param StaffServiceInterface $staffService
     */
    public function __construct(StaffServiceInterface $staffService)
    {
        $this->staffService = $staffService;
    }

    /**
     * Show staff list page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        return view('staff.index');
    }

    /**
     * Show staff details page
     *
     * @param string $id
     * @return View
     */
    public function show(string $id): View
    {
        return view('staff.show', ['id' => $id]);
    }
}

