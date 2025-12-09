<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShiftController extends Controller
{
    /**
     * Show shifts list page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        return view('shifts.index');
    }

    /**
     * Show shift details page
     *
     * @param string $id
     * @return View
     */
    public function show(string $id): View
    {
        return view('shifts.show', ['id' => $id]);
    }
}

