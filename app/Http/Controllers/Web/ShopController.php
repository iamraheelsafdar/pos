<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    /**
     * Show shops list page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        return view('shops.index');
    }

    /**
     * Show shop details page
     *
     * @param string $id
     * @return View
     */
    public function show(string $id): View
    {
        return view('shops.show', ['id' => $id]);
    }
}

