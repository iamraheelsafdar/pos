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

    /**
     * Show inventory item details page
     *
     * @param string $id
     * @return View
     */
    public function show(string $id): View
    {
        return view('inventory.show', ['id' => $id]);
    }
}

