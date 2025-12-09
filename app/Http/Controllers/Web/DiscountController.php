<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiscountController extends Controller
{
    /**
     * Show discounts list page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        return view('discounts.index');
    }

    /**
     * Show discount details page
     *
     * @param string $id
     * @return View
     */
    public function show(string $id): View
    {
        return view('discounts.show', ['id' => $id]);
    }
}

