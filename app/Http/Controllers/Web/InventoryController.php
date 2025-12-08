<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    /**
     * Show inventory list page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        return view('inventory.index');
    }
}

