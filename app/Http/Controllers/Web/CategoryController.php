<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Show categories list page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        return view('categories.index');
    }

    /**
     * Show category details page
     *
     * @param string $id
     * @return View
     */
    public function show(string $id): View
    {
        return view('categories.show', ['id' => $id]);
    }
}

