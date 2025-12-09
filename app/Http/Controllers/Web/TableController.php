<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TableController extends Controller
{
    /**
     * Show tables list page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        return view('tables.index');
    }

    /**
     * Show table details page
     *
     * @param string $id
     * @return View
     */
    public function show(string $id): View
    {
        return view('tables.show', ['id' => $id]);
    }
}

