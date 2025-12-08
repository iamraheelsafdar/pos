<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionApiAuth
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        // If user is authenticated via session (web), set it for API requests
        if (Auth::check() && $request->expectsJson()) {
            // User is already authenticated via session
            return $next($request);
        }
        
        // For API requests without session, check JWT
        if ($request->expectsJson() && !Auth::check()) {
            // Try to authenticate via JWT if token is provided
            try {
                $token = $request->bearerToken() ?? $request->header('Authorization');
                if ($token) {
                    // JWT auth will be handled by jwt.auth middleware if needed
                    return $next($request);
                }
            } catch (\Exception $e) {
                // Continue to next middleware
            }
        }
        
        return $next($request);
    }
}

