<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Show customers list page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        return view('customers.index');
    }

    /**
     * Show customer details page
     *
     * @param string $id
     * @return View
     */
    public function show(string $id): View
    {
        return view('customers.show', ['id' => $id]);
    }
}

