<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    /**
     * Show suppliers list page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        return view('suppliers.index');
    }

    /**
     * Show supplier details page
     *
     * @param string $id
     * @return View
     */
    public function show(string $id): View
    {
        return view('suppliers.show', ['id' => $id]);
    }
}

