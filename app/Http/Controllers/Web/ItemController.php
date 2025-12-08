<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    /**
     * Show items list page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        return view('items.index');
    }

    /**
     * Show create item page
     *
     * @return View
     */
    public function create(): View
    {
        return view('items.create');
    }

    /**
     * Show item details page
     *
     * @param string $id
     * @return View
     */
    public function show(string $id): View
    {
        return view('items.show', ['id' => $id]);
    }
}

