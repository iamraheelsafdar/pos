<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show user profile page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        // Eager load shop and role relationships
        $user = auth()->user()->load(['shop', 'role']);
        return view('profile.index', ['user' => $user]);
    }
}

