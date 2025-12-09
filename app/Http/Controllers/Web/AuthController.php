<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Show login page
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Use Laravel's built-in authentication for web
        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Generate JWT token for API calls
            try {
                $user = Auth::user();
                $token = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($user);
                
                // Store token in session for backend use
                $request->session()->put('jwt_token', $token);
                
                // Redirect with token in response (will be stored in localStorage by frontend)
                return redirect()->intended(route('dashboard.index'))->with('jwt_token', $token);
            } catch (\Exception $e) {
                // If JWT fails, still allow login but log the error
                \Log::error('JWT token generation failed: ' . $e->getMessage());
                // Continue without JWT token - session auth will work
                return redirect()->intended(route('dashboard.index'));
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    /**
     * Handle logout request
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }
}

